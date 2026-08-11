<?php

namespace Database\Seeders;

use App\Modules\SMC\Models\SMCAnalysis;
use App\Modules\Trading\Models\Trade;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SMCAnalysisSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $trades = Trade::all();

        foreach ($trades as $trade) {
            // Randomly determine how many conditions are met
            $conditionsMet = $faker->numberBetween(0, 5);

            $hasLiquiditySweep = $conditionsMet >= 1;
            $hasBreakOfStructure = $conditionsMet >= 2;
            $hasChangeOfCharacter = $conditionsMet >= 3;
            $hasFVG = $conditionsMet >= 4;
            $hasOrderBlock = $conditionsMet >= 5;

            $allConditionsMet = $conditionsMet === 5;
            $validationScore = $conditionsMet * 20;

            SMCAnalysis::updateOrCreate(
                ['trade_id' => $trade->id],
                [
                    'has_liquidity_sweep' => $hasLiquiditySweep,
                    'liquidity_sweep_details' => $hasLiquiditySweep 
                        ? 'Liquidity sweep detected below entry price' 
                        : null,
                    'has_break_of_structure' => $hasBreakOfStructure,
                    'break_of_structure_details' => $hasBreakOfStructure
                        ? 'Break of previous swing low/high confirmed' 
                        : null,
                    'has_change_of_character' => $hasChangeOfCharacter,
                    'change_of_character_details' => $hasChangeOfCharacter
                        ? 'Aggressive reversal pattern detected' 
                        : null,
                    'has_fvg' => $hasFVG,
                    'fvg_details' => $hasFVG
                        ? 'Fair Value Gap identified between key levels' 
                        : null,
                    'has_order_block' => $hasOrderBlock,
                    'order_block_details' => $hasOrderBlock
                        ? 'Institutional order block zone identified' 
                        : null,
                    'all_conditions_met' => $allConditionsMet,
                    'validation_score' => $validationScore,
                    'analysis_notes' => $allConditionsMet
                        ? 'All 5 SMC conditions met - High probability setup'
                        : ($conditionsMet > 0 
                            ? "$conditionsMet out of 5 SMC conditions met"
                            : 'No SMC conditions detected'),
                ]
            );
        }
    }
}