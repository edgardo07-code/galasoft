<?php

namespace App\Services;

class DomainTxtVerifier
{
    public function hasVerificationToken(string $hostname, string $token): bool
    {
        $records = dns_get_record('_galasoft-verification.'.$hostname, DNS_TXT);

        if ($records === false) {
            throw new DomainDnsLookupException('No fue posible consultar el registro TXT del dominio.');
        }

        foreach ($records as $record) {
            $value = $record['txt'] ?? implode('', $record['entries'] ?? []);

            if ($value === 'galasoft-verification='.$token) {
                return true;
            }
        }

        return false;
    }
}
