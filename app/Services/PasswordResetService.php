<?php

namespace App\Services;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use App\Support\EncryptedId;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetService
{
    /**
     * La tabla password_reset_tokens usa el correo como llave primaria. Para
     * respetar la unicidad (empresa_id, tipo_cuenta, email), guardamos una
     * llave compuesta en esa misma columna.
     */
    public function key(User $user): string
    {
        return implode('|', [
            $user->empresa_id,
            $user->tipo_cuenta,
            $user->email,
        ]);
    }

    /**
     * @return Collection<int, User>
     */
    public function candidates(
        string $email,
        string $tipoCuenta,
        ?int $empresaId = null,
        ?string $empresaSlug = null,
    ): Collection {
        return User::withoutGlobalScopes()
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->where('tipo_cuenta', $tipoCuenta)
            ->where('activo', true)
            ->when($empresaId !== null, fn ($query) => $query->where('empresa_id', $empresaId))
            ->when(filled($empresaSlug), fn ($query) => $query->whereHas(
                'empresa',
                fn ($empresaQuery) => $empresaQuery
                    ->where('slug', $empresaSlug)
                    ->where('activa', true),
            ))
            ->with('empresa')
            ->get()
            ->filter(fn (User $user) => $user->empresa !== null && $user->empresa->activa)
            ->values();
    }

    public function sendResetLink(User $user): void
    {
        $user->loadMissing('empresa');

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $this->key($user)],
            [
                'token' => hash('sha256', $token),
                'created_at' => now(),
            ],
        );

        Mail::to($user->email)->send(new ResetPasswordMail(
            $user,
            $token,
            $this->resetUrl($user, $token),
            $this->expireMinutes(),
        ));
    }

    public function resetUrl(User $user, string $token): string
    {
        $user->loadMissing('empresa');

        $parameters = [
            'user' => $user->getRouteKey(),
            'token' => $token,
        ];

        if ($user->tipo_cuenta === User::ACCOUNT_CUSTOMER) {
            return route('password.reset', [
                ...$parameters,
                'empresa' => $user->empresa->slug,
            ]);
        }

        return route('platform.password.reset', $parameters);
    }

    public function findUser(string $routeKey): ?User
    {
        $id = EncryptedId::decode($routeKey);

        if ($id === null) {
            return null;
        }

        return User::withoutGlobalScopes()
            ->with('empresa')
            ->find($id);
    }

    public function tokenIsValid(User $user, string $token): bool
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $this->key($user))
            ->first();

        if ($record === null || ! is_string($record->token)) {
            return false;
        }

        $createdAt = $record->created_at !== null ? Carbon::parse($record->created_at) : null;

        if ($createdAt === null || $createdAt->addMinutes($this->expireMinutes())->isPast()) {
            $this->forget($user);

            return false;
        }

        return hash_equals($record->token, hash('sha256', $token));
    }

    public function reset(User $user, string $password): void
    {
        $user->password = $password;
        $user->setRememberToken(Str::random(60));
        $user->save();

        $this->forget($user);
    }

    public function forget(User $user): void
    {
        DB::table('password_reset_tokens')
            ->where('email', $this->key($user))
            ->delete();
    }

    public function expireMinutes(): int
    {
        return (int) config('auth.passwords.users.expire', 60);
    }
}
