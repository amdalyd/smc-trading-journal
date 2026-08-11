<?php

use App\Modules\Trading\Enums\AssetType;
use App\Modules\Trading\Enums\TradeDirection;
use App\Modules\Trading\Enums\TradeStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('symbol', 20);
            $table->enum('asset_type', AssetType::values());
            $table->enum('direction', [TradeDirection::LONG->value, TradeDirection::SHORT->value]);
            $table->decimal('entry_price', 15, 8);
            $table->decimal('exit_price', 15, 8)->nullable();
            $table->decimal('stop_loss', 15, 8)->nullable();
            $table->decimal('take_profit', 15, 8)->nullable();
            $table->decimal('volume', 15, 8);
            $table->integer('leverage')->nullable()->default(1);
            $table->timestamp('entry_time');
            $table->timestamp('exit_time')->nullable();
            $table->enum('status', [
                TradeStatus::OPEN->value,
                TradeStatus::CLOSED->value,
                TradeStatus::CANCELLED->value,
                TradeStatus::PENDING->value
            ])->default(TradeStatus::OPEN->value);
            $table->text('notes')->nullable();
            $table->string('broker', 100)->nullable();
            $table->string('timeframe', 20)->nullable();
            $table->string('strategy', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'symbol']);
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'entry_time']);
            $table->index(['asset_type']);
            $table->index(['direction']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};