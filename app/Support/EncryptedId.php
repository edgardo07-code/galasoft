<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;
use Throwable;

class EncryptedId
{
    public static function encode(int|string $id): string
    {
        return rtrim(strtr(base64_encode(Crypt::encryptString((string) $id)), '+/', '-_'), '=');
    }

    public static function decode(mixed $token): ?int
    {
        if (! is_string($token) || $token === '') {
            return null;
        }

        try {
            $encoded = strtr($token, '-_', '+/');
            $encoded .= str_repeat('=', (4 - strlen($encoded) % 4) % 4);
            $encrypted = base64_decode($encoded, true);
            $value = is_string($encrypted) ? Crypt::decryptString($encrypted) : '';

            return ctype_digit($value) ? (int) $value : null;
        } catch (Throwable) {
            return null;
        }
    }
}
