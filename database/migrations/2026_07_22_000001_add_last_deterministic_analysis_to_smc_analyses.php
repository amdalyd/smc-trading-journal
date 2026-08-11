<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('smc_analyses', function (Blueprint $table) {
            if (!Schema::hasColumn('smc_analyses', 'last_deterministic_analysis_at')) {
                $table->timestamp('last_deterministic_analysis_at')->nullable()->after('analysis_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('smc_analyses', function (Blueprint $table) {
            if (Schema::hasColumn('smc_analyses', 'last_deterministic_analysis_at')) {
                $table->dropColumn('last_deterministic_analysis_at');
            }
        });
    }
};
