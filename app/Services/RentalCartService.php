<?php

namespace App\Services;

use App\Models\ItemCarrito;
use App\Models\Reserva;
use App\Models\UnidadPrenda;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalCartService
{
    public function queryFor(Request $request): Builder
    {
        $query = ItemCarrito::query()
            ->where('expira_en', '>', now());

        if ($request->user()) {
            return $query->where('usuario_id', $request->user()->id);
        }

        return $query->whereNull('usuario_id')
            ->where('sesion_id', $request->session()->getId());
    }

    public function itemsFor(Request $request): Collection
    {
        return $this->queryFor($request)
            ->with('unidadPrenda.prenda')
            ->orderBy('id')
            ->get();
    }

    public function removeExpired(): void
    {
        ItemCarrito::where('expira_en', '<=', now())->delete();
    }

    public function add(Request $request, int $unitId, string $startDate, string $endDate): ItemCarrito
    {
        $start = CarbonImmutable::parse($startDate)->startOfDay();
        $end = CarbonImmutable::parse($endDate)->startOfDay();
        $blockedUntil = $end->addDays((int) config('galasoft.rental_cleanup_buffer_days', 2));

        return DB::transaction(function () use ($request, $unitId, $start, $end, $blockedUntil): ItemCarrito {
            $unit = UnidadPrenda::with('prenda')->lockForUpdate()->findOrFail($unitId);
            $this->ensureAvailable($unit, $start, $blockedUntil);

            return ItemCarrito::create([
                'usuario_id' => $request->user()?->id,
                'sesion_id' => $request->user() ? null : $request->session()->getId(),
                'unidad_prenda_id' => $unit->id,
                'fecha_inicio' => $start->toDateString(),
                'fecha_fin' => $end->toDateString(),
                'bloqueado_hasta' => $blockedUntil->toDateString(),
                'expira_en' => now()->addMinutes(30),
            ]);
        });
    }

    public function quote(ItemCarrito $item): array
    {
        $unit = $item->unidadPrenda;
        $garment = $unit->prenda;
        $days = max(1, $item->fecha_inicio->diffInDays($item->fecha_fin));
        $rental = round((float) $garment->tarifa_alquiler_dia * $days, 2);

        return [
            'dias' => $days,
            'tarifa_diaria' => (float) $garment->tarifa_alquiler_dia,
            'alquiler' => $rental,
            'deposito' => (float) $garment->deposito_garantia,
        ];
    }

    public function claimGuestCart(User $user, string $sessionId): int
    {
        $claimed = 0;
        $guestItems = ItemCarrito::whereNull('usuario_id')
            ->where('sesion_id', $sessionId)
            ->where('expira_en', '>', now())
            ->orderBy('id')
            ->get();

        foreach ($guestItems as $item) {
            DB::transaction(function () use ($user, $item, &$claimed): void {
                $unit = UnidadPrenda::with('prenda')->lockForUpdate()->find($item->unidad_prenda_id);

                if (! $unit) {
                    $item->delete();

                    return;
                }

                $duplicate = ItemCarrito::where('usuario_id', $user->id)
                    ->where('unidad_prenda_id', $item->unidad_prenda_id)
                    ->whereDate('fecha_inicio', $item->fecha_inicio)
                    ->whereDate('fecha_fin', $item->fecha_fin)
                    ->exists();

                if ($duplicate || ! $this->isAvailable(
                    $unit,
                    CarbonImmutable::parse($item->fecha_inicio),
                    CarbonImmutable::parse($item->bloqueado_hasta),
                    $item->id
                )) {
                    $item->delete();

                    return;
                }

                $item->update([
                    'usuario_id' => $user->id,
                    'sesion_id' => null,
                ]);
                $claimed++;
            });
        }

        return $claimed;
    }

    public function forgetGuestCart(string $sessionId): void
    {
        ItemCarrito::whereNull('usuario_id')->where('sesion_id', $sessionId)->delete();
    }

    public function ensureAvailable(
        UnidadPrenda $unit,
        CarbonImmutable $start,
        CarbonImmutable $blockedUntil,
        ?int $ignoreCartItemId = null
    ): void {
        if (! $this->isAvailable($unit, $start, $blockedUntil, $ignoreCartItemId)) {
            throw ValidationException::withMessages([
                'unidad_prenda_id' => 'La prenda no está disponible para las fechas seleccionadas.',
            ]);
        }
    }

    private function isAvailable(
        UnidadPrenda $unit,
        CarbonImmutable $start,
        CarbonImmutable $blockedUntil,
        ?int $ignoreCartItemId = null
    ): bool {
        if ($unit->estado !== 'disponible' || ! $unit->prenda?->activo) {
            return false;
        }

        $hasReservation = Reserva::where('unidad_prenda_id', $unit->id)
            ->whereNotIn('estado', ['cancelada', 'completada'])
            ->whereDate('fecha_inicio', '<=', $blockedUntil->toDateString())
            ->whereDate('bloqueado_hasta', '>=', $start->toDateString())
            ->exists();

        if ($hasReservation) {
            return false;
        }

        return ! ItemCarrito::where('unidad_prenda_id', $unit->id)
            ->where('expira_en', '>', now())
            ->whereDate('fecha_inicio', '<=', $blockedUntil->toDateString())
            ->whereDate('bloqueado_hasta', '>=', $start->toDateString())
            ->when($ignoreCartItemId, fn (Builder $query) => $query->whereKeyNot($ignoreCartItemId))
            ->exists();
    }
}
