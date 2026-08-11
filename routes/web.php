<?php
use App\Http\Controllers\ProfileController;
use App\Modules\Analytics\Controllers\AnalyticsController;
use App\Modules\SMC\Controllers\SMCAnalysisController;
use App\Modules\Trading\Controllers\TradeController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    
    Route::prefix('trades')->name('trades.')->group(function () {
        Route::get('/', [TradeController::class, 'index'])->name('index');
        Route::get('/create', [TradeController::class, 'create'])->name('create');
        Route::post('/', [TradeController::class, 'store'])->name('store');
        Route::get('/{trade}', [TradeController::class, 'show'])->name('show');
        Route::get('/{trade}/edit', [TradeController::class, 'edit'])->name('edit');
        Route::put('/{trade}', [TradeController::class, 'update'])->name('update');
        Route::delete('/{trade}', [TradeController::class, 'destroy'])->name('destroy');
        Route::post('/{trade}/close', [TradeController::class, 'close'])->name('close');
        Route::get('/export', [TradeController::class, 'export'])->name('export');
        
        Route::prefix('{trade}/smc')->name('smc.')->group(function () {
            Route::get('/', [SMCAnalysisController::class, 'show'])->name('show');
            Route::post('/reanalyze', [SMCAnalysisController::class, 'reanalyze'])->name('reanalyze');
            Route::put('/analysis/{analysis}', [SMCAnalysisController::class, 'update'])->name('update');
        });
    });
    
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/performance', [AnalyticsController::class, 'performance'])->name('performance');
        Route::get('/smc-statistics', [AnalyticsController::class, 'smcStatistics'])->name('smc-statistics');
        Route::get('/decision-assistant', [AnalyticsController::class, 'decisionAssistant'])->name('decision-assistant');
    });

    Route::post('/smc/reanalyze-all', [SMCAnalysisController::class, 'reanalyzeAll'])->name('smc.reanalyze-all');
    
    Route::get('/high-probability', [SMCAnalysisController::class, 'highProbabilityTrades'])->name('high-probability');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/welcome', function () { return view('welcome'); })->name('welcome');

Route::get('/test-livewire', function () {
    return view('test-livewire');
})->middleware(['auth', 'verified']);