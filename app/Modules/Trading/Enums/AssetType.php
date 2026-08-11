<?php

namespace App\Modules\Trading\Enums;

enum AssetType: string
{
    case FOREX = 'forex';
    case CRYPTO = 'crypto';
    case STOCK = 'stock';
    case COMMODITY = 'commodity';
    case INDEX = 'index';

    public function label(): string
    {
        return match($this) {
            self::FOREX => 'Forex',
            self::CRYPTO => 'Cryptocurrency',
            self::STOCK => 'Stock',
            self::COMMODITY => 'Commodity',
            self::INDEX => 'Index',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}