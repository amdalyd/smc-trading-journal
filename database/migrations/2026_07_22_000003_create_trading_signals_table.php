<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trading_signals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trade_id')->nullable()->constrained()->cascadeOnDelete();
            
            $table->string('symbol');
            $table->string('timeframe');
            $table->enum('direction', ['long', 'short']);
            $table->enum('signal_type', ['entry', 'exit', 'alert']);
            
            // Signal details
            $table->text('description');
            $table->decimal('price', 12, 6);
            $table->timestamp('occurred_at')->index();
            
            // Conditions met
            $table->json('conditions_met')->nullable(); // Array of conditions
            $table->integer('confidence_score')->default(0); // 0-100
            
            // Status
            $table->enum('status', ['pending', 'executed', 'missed', 'cancelled'])->default('pending');
            $table->timestamp('executed_at')->nullable();
            
            $table->timestamps();
            
            $table->index(['user_id', 'symbol', 'timeframe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trading_signals');
    }
};
