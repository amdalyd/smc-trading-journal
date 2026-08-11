<?php

namespace App\Modules\Trading\Enums;

enum TradeStatus: string
{
    case OPEN = 'open';
    case CLOSED = 'closed';
    case CANCELLED = 'cancelled';
    case PENDING = 'pending';

    public function label(): string
    {
        return match($this) {
            self::OPEN => 'Open',
            self::CLOSED => 'Closed',
            self::CANCELLED => 'Cancelled',
            self::PENDING => 'Pending',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::OPEN => 'blue',
            self::CLOSED => 'gray',
            self::CANCELLED => 'red',
            self::PENDING => 'yellow',
        };
    }
}