<?php

namespace App\Enums;

enum PricingModel: string
{
    case Hourly = 'hourly';
    case Fixed = 'fixed';

    public function label(): string
    {
        return match ($this) {
            self::Hourly => 'Per hour',
            self::Fixed => 'Fixed price',
        };
    }
}
