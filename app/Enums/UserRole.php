<?php

namespace App\Enums;

enum UserRole: string
{
    case Provider = 'provider';
    case Administrator = 'administrator';

    public function isAdministrator(): bool
    {
        return $this === self::Administrator;
    }

    public function isProvider(): bool
    {
        return $this === self::Provider;
    }
}
