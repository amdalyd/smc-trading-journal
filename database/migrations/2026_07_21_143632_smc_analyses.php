<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smc_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trade_id')->constrained()->cascadeOnDelete()->unique();
            $table->boolean('has_liquidity_sweep')->default(false);
            $table->text('liquidity_sweep_details')->nullable();
            $table->boolean('has_break_of_structure')->default(false);
            $table->text('break_of_structure_details')->nullable();
            $table->boolean('has_change_of_character')->default(false);
            $table->text('change_of_character_details')->nullable();
            $table->boolean('has_fvg')->default(false);
            $table->text('fvg_details')->nullable();
            $table->boolean('has_order_block')->default(false);
            $table->text('order_block_details')->nullable();
            $table->boolean('all_conditions_met')->default(false);
            $table->integer('validation_score')->default(0);
            $table->text('analysis_notes')->nullable();
            $table->timestamps();

            $table->index(['trade_id']);
            $table->index(['all_conditions_met']);
            $table->index(['validation_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smc_analyses');
    }
};