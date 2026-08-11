<?php

namespace App\Modules\SMC\Enums;

enum SMCCondition: string
{
    case LIQUIDITY_SWEEP = 'liquidity_sweep';
    case BREAK_OF_STRUCTURE = 'break_of_structure';
    case CHANGE_OF_CHARACTER = 'change_of_character';
    case FAIR_VALUE_GAP = 'fvg';
    case ORDER_BLOCK = 'order_block';

    public function label(): string
    {
        return match($this) {
            self::LIQUIDITY_SWEEP => 'Liquidity Sweep',
            self::BREAK_OF_STRUCTURE => 'Break of Structure',
            self::CHANGE_OF_CHARACTER => 'Change of Character',
            self::FAIR_VALUE_GAP => 'Fair Value Gap (FVG)',
            self::ORDER_BLOCK => 'Order Block',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::LIQUIDITY_SWEEP => 'Price sweeps through previous liquidity zones before reversing',
            self::BREAK_OF_STRUCTURE => 'Price breaks previous high/low structure',
            self::CHANGE_OF_CHARACTER => 'Price shows aggressive reversal behavior',
            self::FAIR_VALUE_GAP => 'Imbalance between buyers and sellers creating a gap',
            self::ORDER_BLOCK => 'Area where large orders were executed, acting as support/resistance',
        };
    }

    public static function all(): array
    {
        return [
            self::LIQUIDITY_SWEEP,
            self::BREAK_OF_STRUCTURE,
            self::CHANGE_OF_CHARACTER,
            self::FAIR_VALUE_GAP,
            self::ORDER_BLOCK,
        ];
    }
}