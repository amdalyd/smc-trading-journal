<?php
namespace Database\Factories;
use App\Modules\SMC\Models\SMCAnalysis;
use Illuminate\Database\Eloquent\Factories\Factory;

class SMCAnalysisFactory extends Factory
{
    protected $model = SMCAnalysis::class;
    public function definition(): array
    {
        $conditionsMet = $this->faker->numberBetween(0, 5);
        return [
            'has_liquidity_sweep' => $conditionsMet >= 1, 'liquidity_sweep_details' => $conditionsMet >= 1 ? 'Liquidity sweep detected' : null,
            'has_break_of_structure' => $conditionsMet >= 2, 'break_of_structure_details' => $conditionsMet >= 2 ? 'Break of structure confirmed' : null,
            'has_change_of_character' => $conditionsMet >= 3, 'change_of_character_details' => $conditionsMet >= 3 ? 'Change of character detected' : null,
            'has_fvg' => $conditionsMet >= 4, 'fvg_details' => $conditionsMet >= 4 ? 'Fair Value Gap identified' : null,
            'has_order_block' => $conditionsMet >= 5, 'order_block_details' => $conditionsMet >= 5 ? 'Order block zone identified' : null,
            'all_conditions_met' => $conditionsMet === 5, 'validation_score' => $conditionsMet * 20,
            'analysis_notes' => $conditionsMet === 5 ? 'All 5 SMC conditions met' : null,
        ];
    }
}