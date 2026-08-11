<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('trades', 'profit_loss')) {
            Schema::table('trades', function (Blueprint $table) {
                $table->decimal('profit_loss', 15, 8)->nullable()->after('volume');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('trades', 'profit_loss')) {
            Schema::table('trades', function (Blueprint $table) {
                $table->dropColumn('profit_loss');
            });
        }
    }
};
