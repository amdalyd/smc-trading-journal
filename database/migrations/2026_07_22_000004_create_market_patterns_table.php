<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_patterns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('symbol');
            $table->string('timeframe');
            $table->string('pattern_name'); // e.g., "Double Bottom", "H&S", "Breakout"
            
            // Pattern details
            $table->timestamp('pattern_start')->index();
            $table->timestamp('pattern_end')->nullable();
            $table->decimal('entry_level', 12, 6);
            $table->decimal('stop_level', 12, 6);
            $table->decimal('target_level', 12, 6);
            
            // Performance
            $table->decimal('expected_profit', 12, 6)->nullable();
            $table->decimal('risk_reward_ratio', 5, 2)->nullable();
            
            // Status
            $table->enum('status', ['forming', 'confirmed', 'broken', 'expired'])->default('forming');
            $table->timestamp('confirmation_at')->nullable();
            
            // Analysis
            $table->text('analysis_notes')->nullable();
            $table->json('conditions')->nullable(); // SMC conditions met
            
            $table->timestamps();
            
            $table->index(['user_id', 'symbol', 'timeframe']);
            $table->index(['pattern_start', 'pattern_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_patterns');
    }
};
