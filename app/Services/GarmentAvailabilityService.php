<?php

namespace App\Services;

use App\Models\ItemCarrito;
use App\Models\Prenda;
use App\Models\Reserva;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class GarmentAvailabilityService
{
    /**
     * Resume los bloqueos vigentes de cada prenda: reservas confirmadas y
     * unidades retenidas por carritos (30 minutos), junto con la próxima
     * fecha en la que la prenda vuelve a estar disponible.
     *
     * @param  Collection<int, Prenda>  $prendas
     * @return array<int, array{
     *     intervalos: array<int, array{inicio: string, fin: string, bloqueado_hasta: string, etiqueta: string, tipo: string}>,
     *     proxima: string|null,
     *     unidades: array<int, array{
     *         intervalos: array<int, array{inicio: string, fin: string, bloqueado_hasta: string, etiqueta: string, tipo: string}>,
     *         proxima: string|null
     *     }>
     * }>
     */
    public function forPrendas(Collection $prendas): array
    {
        $unidades = $prendas->pluck('unidades')->flatten(1)->keyBy('id');
        $hoy = CarbonImmutable::today();

        if ($unidades->isEmpty()) {
            return $prendas->mapWithKeys(fn (Prenda $prenda): array => [$prenda->id => [
                'intervalos' => [],
                'proxima' => null,
                'unidades' => [],
            ]])->all();
        }

        $unidadIds = $unidades->keys()->all();

        $reservas = Reserva::query()
            ->whereIn('unidad_prenda_id', $unidadIds)
            ->whereNotIn('estado', ['cancelada', 'completada'])
            ->get()
            ->groupBy('unidad_prenda_id');

        $retenciones = ItemCarrito::query()
            ->whereIn('unidad_prenda_id', $unidadIds)
            ->where('expira_en', '>', now())
            ->get()
            ->groupBy('unidad_prenda_id');

        $porUnidad = $unidades->mapWithKeys(function ($unidad, int $id) use ($reservas, $retenciones, $hoy): array {
            $intervalos = collect()
                ->merge(($reservas->get($id) ?? collect())->map(
                    fn (Reserva $reserva): array => $this->intervalo($reserva, 'Reserva')
                ))
                ->merge(($retenciones->get($id) ?? collect())->map(
                    fn (ItemCarrito $item): array => $this->intervalo($item, 'En carrito')
                ))
                ->filter(fn (array $intervalo): bool => $intervalo['bloqueado_hasta'] >= $hoy->toDateString())
                ->sortBy('inicio')
                ->values();

            return [$id => [
                'intervalos' => $intervalos->all(),
                'proxima' => in_array($unidad->estado, ['disponible', 'reservado', 'alquilado'], true)
                    ? $this->proximaDisponible($intervalos, $hoy, $unidad->estado === 'disponible')
                    : null,
            ]];
        });

        return $prendas->mapWithKeys(function (Prenda $prenda) use ($porUnidad, $hoy): array {
            $unidadesPayload = $prenda->unidades
                ->mapWithKeys(fn ($unidad): array => [$unidad->id => $porUnidad->get($unidad->id) ?? [
                    'intervalos' => [],
                    'proxima' => $unidad->estado === 'disponible' ? $hoy->toDateString() : null,
                ]])
                ->all();

            $intervalos = collect($unidadesPayload)
                ->pluck('intervalos')
                ->flatten(1)
                ->sortBy('inicio')
                ->values();

            $proxima = collect($unidadesPayload)
                ->pluck('proxima')
                ->filter()
                ->sort()
                ->first();

            return [$prenda->id => [
                'intervalos' => $intervalos->all(),
                'proxima' => $proxima,
                'unidades' => $unidadesPayload,
            ]];
        })->all();
    }

    /**
     * @return array{inicio: string, fin: string, bloqueado_hasta: string, etiqueta: string, tipo: string}
     */
    private function intervalo(Reserva|ItemCarrito $bloqueo, string $tipo): array
    {
        $inicio = CarbonImmutable::parse($bloqueo->fecha_inicio);
        $fin = CarbonImmutable::parse($bloqueo->fecha_fin);

        return [
            'inicio' => $inicio->toDateString(),
            'fin' => $fin->toDateString(),
            'bloqueado_hasta' => CarbonImmutable::parse($bloqueo->bloqueado_hasta)->toDateString(),
            'etiqueta' => $inicio->format('d/m/Y').' – '.$fin->format('d/m/Y'),
            'tipo' => $tipo,
        ];
    }

    /**
     * Encuentra la primera fecha libre. Si la unidad ya está disponible hoy,
     * respeta el hueco actual; si está reservada o alquilada, avanza hasta el
     * final del primer bloqueo vigente o futuro.
     *
     * @param  Collection<int, array{inicio: string, bloqueado_hasta: string}>  $intervalos
     */
    private function proximaDisponible(Collection $intervalos, CarbonImmutable $hoy, bool $disponibleAhora): ?string
    {
        if ($intervalos->isEmpty()) {
            return $disponibleAhora ? $hoy->toDateString() : null;
        }

        $cursor = $hoy;
        $encontrado = false;

        foreach ($intervalos->sortBy('inicio') as $intervalo) {
            $inicio = CarbonImmutable::parse($intervalo['inicio']);
            $bloqueadoHasta = CarbonImmutable::parse($intervalo['bloqueado_hasta']);

            if ($bloqueadoHasta->lessThan($cursor)) {
                continue;
            }

            if ($inicio->greaterThan($cursor) && ($encontrado || $disponibleAhora)) {
                break;
            }

            $cursor = $bloqueadoHasta->addDay();
            $encontrado = true;
        }

        return $encontrado ? $cursor->toDateString() : ($disponibleAhora ? $hoy->toDateString() : null);
    }
}
