<?php

namespace App\Modules\Trading\Enums;

enum TradeDirection: string
{
    case LONG = 'long';
    case SHORT = 'short';

    public function label(): string
    {
        return match($this) {
            self::LONG => 'Long',
            self::SHORT => 'Short',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::LONG => 'green',
            self::SHORT => 'red',
        };
    }
}