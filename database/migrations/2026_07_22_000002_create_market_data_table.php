<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('symbol');
            $table->string('timeframe')->default('1H'); // 1M, 5M, 15M, 1H, 4H, 1D, etc.
            $table->timestamp('timestamp')->index();
            
            // OHLC data
            $table->decimal('open', 12, 6);
            $table->decimal('high', 12, 6);
            $table->decimal('low', 12, 6);
            $table->decimal('close', 12, 6);
            $table->decimal('volume', 20, 2)->nullable();
            
            // Technical indicators (cached)
            $table->decimal('sma_20', 12, 6)->nullable();
            $table->decimal('sma_50', 12, 6)->nullable();
            $table->decimal('rsi_14', 5, 2)->nullable();
            $table->decimal('macd', 12, 6)->nullable();
            $table->decimal('atr_14', 12, 6)->nullable();
            
            $table->timestamps();
            
            $table->unique(['user_id', 'symbol', 'timeframe', 'timestamp']);
            $table->index(['symbol', 'timeframe', 'timestamp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_data');
    }
};
