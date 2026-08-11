# 📊 MarketData & MarketPattern - Guide Complet

**Date**: 23 Juillet 2026  
**Status**: Documentation Complète

---

## 🎯 Vue d'Ensemble

Deux tables critiques supportent la validation SMC:

```
┌─────────────────────────────────────────────────────────┐
│                  ARCHITECTURE TRADING                   │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  User creates TRADE                                    │
│         ↓                                               │
│  ┌─────────────────────────┐                          │
│  │ trades                  │                          │
│  │ ├─ symbol, entry_price  │                          │
│  │ ├─ volume, timeframe    │                          │
│  │ └─ status               │                          │
│  └─────────────────────────┘                          │
│         ↓ (references)                                 │
│  ┌─────────────────────────┐                          │
│  │ market_data             │  ← OHLC data            │
│  │ ├─ symbol, timeframe    │    Technical data       │
│  │ ├─ open, high, low, close │                       │
│  │ ├─ volume, RSI, MACD    │                          │
│  │ └─ timestamp            │                          │
│  └─────────────────────────┘                          │
│         ↓ (validates)                                  │
│  ┌─────────────────────────┐                          │
│  │ smc_analyses            │  ← Scores              │
│  │ ├─ liquidity_sweep      │                          │
│  │ ├─ break_of_structure   │                          │
│  │ ├─ conditions_met       │                          │
│  │ └─ reliability_score    │                          │
│  └─────────────────────────┘                          │
│                                                         │
│  PATTERNS detected from MARKET_DATA                    │
│         ↓                                               │
│  ┌─────────────────────────┐                          │
│  │ market_patterns         │  ← Setup patterns       │
│  │ ├─ pattern_name         │    (Double Bottom,     │
│  │ ├─ entry_level          │     Breakout, etc.)    │
│  │ ├─ risk_reward_ratio    │                          │
│  │ └─ conditions (JSON)    │                          │
│  └─────────────────────────┘                          │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 📋 TABLE 1: market_data

### **Rôle Absolu**

La table `market_data` est le **cœur des données de marché**:
- ✅ Stocke les données OHLC (Open, High, Low, Close) par timeframe
- ✅ Calcule les indicateurs techniques (RSI, MACD, SMA, ATR)
- ✅ Permet la validation réelle des conditions SMC
- ✅ Historique complet pour backtesting

### **Structure**

```
market_data
├─ id (PK)
├─ user_id (FK) → users
├─ symbol (VARCHAR)        Ex: "EURUSD", "BTCUSD"
├─ timeframe (VARCHAR)     Ex: "1H", "4H", "1D"
├─ timestamp (DATETIME)    Ex: 2026-07-23 15:00:00
│
├─ OHLC Data:
│  ├─ open (DECIMAL:6)     1.0950
│  ├─ high (DECIMAL:6)     1.0975
│  ├─ low (DECIMAL:6)      1.0940
│  └─ close (DECIMAL:6)    1.0965
│
├─ volume (DECIMAL:2)      1000000.00
│
├─ Indicators (calculated):
│  ├─ sma_20 (DECIMAL:6)
│  ├─ sma_50 (DECIMAL:6)
│  ├─ rsi_14 (DECIMAL:2)
│  ├─ macd (DECIMAL:6)
│  └─ atr_14 (DECIMAL:6)
│
└─ UNIQUE(user_id, symbol, timeframe, timestamp)
```

### **Comment Remplir market_data**

#### **Option 1: API Externe (Recommandé)**

```php
// app/Modules/Trading/Services/MarketDataService.php

namespace App\Modules\Trading\Services;

use App\Modules\Trading\Models\MarketData;
use Illuminate\Support\Facades\Http;

class MarketDataService {
    
    /**
     * Fetch & store market data from API
     * Providers: Alpha Vantage, Polygon.io, Twelvedata, etc.
     */
    public function fetchAndStoreMarketData(
        string $symbol, 
        string $timeframe = '1H'
    ): void {
        // Example with Alpha Vantage
        $response = Http::get('https://www.alphavantage.co/query', [
            'function' => 'TIME_SERIES_INTRADAY',
            'symbol' => $symbol,
            'interval' => $timeframe,
            'apikey' => config('services.alpha_vantage.key'),
        ]);

        $timeSeries = $response->json()['Time Series (1h)'] ?? [];

        foreach ($timeSeries as $timestamp => $candle) {
            MarketData::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'symbol' => $symbol,
                    'timeframe' => $timeframe,
                    'timestamp' => $timestamp,
                ],
                [
                    'open' => (float) $candle['1. open'],
                    'high' => (float) $candle['2. high'],
                    'low' => (float) $candle['3. low'],
                    'close' => (float) $candle['4. close'],
                    'volume' => (float) $candle['5. volume'],
                    'sma_20' => $this->calculateSMA($symbol, 20),
                    'sma_50' => $this->calculateSMA($symbol, 50),
                    'rsi_14' => $this->calculateRSI($symbol, 14),
                    'atr_14' => $this->calculateATR($symbol, 14),
                ]
            );
        }
    }

    /**
     * Calculate Simple Moving Average
     */
    private function calculateSMA(string $symbol, int $period): float
    {
        return MarketData::where('symbol', $symbol)
            ->orderBy('timestamp', 'desc')
            ->limit($period)
            ->average('close');
    }

    /**
     * Calculate RSI (Relative Strength Index)
     */
    private function calculateRSI(string $symbol, int $period): float
    {
        $candles = MarketData::where('symbol', $symbol)
            ->orderBy('timestamp', 'desc')
            ->limit($period + 1)
            ->pluck('close')
            ->toArray();

        $gains = 0;
        $losses = 0;

        for ($i = 0; $i < count($candles) - 1; $i++) {
            $change = $candles[$i] - $candles[$i + 1];
            if ($change > 0) {
                $gains += $change;
            } else {
                $losses += abs($change);
            }
        }

        $avgGain = $gains / $period;
        $avgLoss = $losses / $period;
        $rs = $avgLoss === 0 ? 100 : $avgGain / $avgLoss;
        return round(100 - (100 / (1 + $rs)), 2);
    }

    /**
     * Calculate ATR (Average True Range)
     */
    private function calculateATR(string $symbol, int $period): float
    {
        $candles = MarketData::where('symbol', $symbol)
            ->orderBy('timestamp', 'desc')
            ->limit($period + 1)
            ->get();

        $trueRanges = [];
        foreach ($candles as $candle) {
            $tr = max(
                $candle->high - $candle->low,
                abs($candle->high - ($candle->close ?? 0)),
                abs($candle->low - ($candle->close ?? 0))
            );
            $trueRanges[] = $tr;
        }

        return count($trueRanges) > 0 
            ? array_sum($trueRanges) / count($trueRanges) 
            : 0;
    }
}
```

#### **Option 2: Seeder (Données de Test)**

```php
// database/seeders/MarketDataSeeder.php

namespace Database\Seeders;

use App\Modules\Trading\Models\MarketData;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MarketDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $symbols = ['EURUSD', 'GBPUSD', 'BTCUSD', 'AAPL'];
        $timeframes = ['1H', '4H', '1D'];

        foreach ($symbols as $symbol) {
            foreach ($timeframes as $timeframe) {
                // Generate last 100 candles
                $basePrice = $this->getBasePrice($symbol);
                
                for ($i = 100; $i >= 0; $i--) {
                    $timestamp = Carbon::now()
                        ->subHours($i)
                        ->startOfHour();

                    // Generate realistic OHLC
                    $open = $basePrice + rand(-100, 100) / 100;
                    $close = $open + rand(-50, 50) / 100;
                    $high = max($open, $close) + rand(10, 50) / 100;
                    $low = min($open, $close) - rand(10, 50) / 100;
                    $volume = rand(100000, 5000000);

                    MarketData::create([
                        'user_id' => $user->id,
                        'symbol' => $symbol,
                        'timeframe' => $timeframe,
                        'timestamp' => $timestamp,
                        'open' => $open,
                        'high' => $high,
                        'low' => $low,
                        'close' => $close,
                        'volume' => $volume,
                        'sma_20' => $basePrice,
                        'sma_50' => $basePrice - 0.0050,
                        'rsi_14' => rand(30, 70),
                        'macd' => rand(-100, 100) / 10000,
                        'atr_14' => 0.0050,
                    ]);
                }
            }
        }
    }

    private function getBasePrice(string $symbol): float
    {
        return match ($symbol) {
            'EURUSD' => 1.0950,
            'GBPUSD' => 1.2750,
            'BTCUSD' => 65000.00,
            'AAPL' => 230.50,
            default => 100.00,
        };
    }
}
```

---

## 🎨 TABLE 2: market_patterns

### **Rôle Absolu**

La table `market_patterns` **détecte et sauvegarde les patterns de configuration**:
- ✅ Double Bottom, Head & Shoulders, Breakouts, etc.
- ✅ Calcule automatiquement l'entrée optimale et le R:R
- ✅ Associe les conditions SMC meetées
- ✅ Propose des setup haute probabilité

### **Structure**

```
market_patterns
├─ id (PK)
├─ user_id (FK) → users
├─ symbol (VARCHAR)             "EURUSD"
├─ timeframe (VARCHAR)          "1H", "4H"
├─ pattern_name (VARCHAR)       "Double Bottom", "Breakout"
│
├─ Pattern Timing:
│  ├─ pattern_start (DATETIME)  2026-07-20 10:00:00
│  ├─ pattern_end (DATETIME)    2026-07-23 15:00:00
│  └─ confirmation_at (DATE)    2026-07-23 14:30:00
│
├─ Setup Levels:
│  ├─ entry_level (DECIMAL:6)   1.0950
│  ├─ stop_level (DECIMAL:6)    1.0920
│  └─ target_level (DECIMAL:6)  1.1000
│
├─ Performance:
│  ├─ risk_reward_ratio (DECIMAL:2)  2.5
│  ├─ expected_profit (DECIMAL:6)    0.0050
│  └─ status (ENUM)             "forming" → "confirmed"
│
├─ Analysis:
│  ├─ analysis_notes (TEXT)     Description détaillée
│  └─ conditions (JSON)         {"liquidity_sweep": true, ...}
│
└─ Indices: (user_id, symbol, timeframe), (pattern_start, pattern_end)
```

### **Comment Remplir market_patterns**

#### **Option 1: Pattern Detection Service**

```php
// app/Modules/Trading/Services/PatternDetectionService.php

namespace App\Modules\Trading\Services;

use App\Modules\Trading\Models\MarketData;
use App\Modules\Trading\Models\MarketPattern;

class PatternDetectionService {
    
    /**
     * Detect Double Bottom Pattern
     */
    public function detectDoubleBottom(
        string $symbol, 
        string $timeframe = '1H'
    ): void {
        $candles = MarketData::where('symbol', $symbol)
            ->where('timeframe', $timeframe)
            ->orderBy('timestamp', 'asc')
            ->limit(50)
            ->get();

        for ($i = 10; $i < count($candles) - 10; $i++) {
            $firstBottom = $candles[$i]->low;
            $secondBottom = $candles[$i + 5]->low;
            
            // Detect double bottom (2 similar lows)
            if (abs($firstBottom - $secondBottom) / $firstBottom < 0.01) {
                $resistance = $candles->slice($i, 5)->max('high')->high;
                
                // Valid breakout from resistance
                if ($candles[$i + 10]->close > $resistance) {
                    $entryLevel = $resistance + 0.0005;
                    $stopLevel = min($firstBottom, $secondBottom) - 0.0010;
                    $targetLevel = $entryLevel + ($entryLevel - $stopLevel) * 2;
                    
                    MarketPattern::create([
                        'user_id' => auth()->id(),
                        'symbol' => $symbol,
                        'timeframe' => $timeframe,
                        'pattern_name' => 'Double Bottom',
                        'pattern_start' => $candles[$i]->timestamp,
                        'pattern_end' => $candles[$i + 10]->timestamp,
                        'entry_level' => $entryLevel,
                        'stop_level' => $stopLevel,
                        'target_level' => $targetLevel,
                        'risk_reward_ratio' => ($targetLevel - $entryLevel) / ($entryLevel - $stopLevel),
                        'status' => 'confirmed',
                        'confirmation_at' => now(),
                        'conditions' => json_encode([
                            'double_bottom' => true,
                            'resistance_breakout' => true,
                            'volume_confirmation' => true,
                        ]),
                    ]);
                }
            }
        }
    }

    /**
     * Detect Liquidity Sweep + Reversal
     */
    public function detectLiquiditySweepReversal(
        string $symbol,
        string $timeframe = '1H'
    ): void {
        $candles = MarketData::where('symbol', $symbol)
            ->where('timeframe', $timeframe)
            ->orderBy('timestamp', 'asc')
            ->limit(50)
            ->get();

        for ($i = 5; $i < count($candles) - 5; $i++) {
            // Find swing high
            $swingHigh = $candles[$i]->high;
            
            // Check if price sweeps through (5% above)
            $sweep = $candles[$i + 2]->high > $swingHigh * 1.005;
            
            // Check if reversing (closing below entry)
            $reversal = $candles[$i + 4]->close < $candles[$i]->close;
            
            if ($sweep && $reversal) {
                $entryLevel = $candles[$i]->close;
                $stopLevel = $candles[$i + 2]->high + 0.0010;
                $targetLevel = $swingHigh - ($stopLevel - $entryLevel) * 2;
                
                MarketPattern::create([
                    'user_id' => auth()->id(),
                    'symbol' => $symbol,
                    'timeframe' => $timeframe,
                    'pattern_name' => 'Liquidity Sweep + Reversal',
                    'pattern_start' => $candles[$i]->timestamp,
                    'pattern_end' => $candles[$i + 4]->timestamp,
                    'entry_level' => $entryLevel,
                    'stop_level' => $stopLevel,
                    'target_level' => $targetLevel,
                    'risk_reward_ratio' => ($entryLevel - $targetLevel) / ($stopLevel - $entryLevel),
                    'status' => 'confirmed',
                    'conditions' => json_encode([
                        'liquidity_sweep' => true,
                        'reversal' => true,
                    ]),
                ]);
            }
        }
    }
}
```

#### **Option 2: Seeder pour Tests**

```php
// database/seeders/MarketPatternSeeder.php

namespace Database\Seeders;

use App\Modules\Trading\Models\MarketPattern;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MarketPatternSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $patterns = [
            [
                'symbol' => 'EURUSD',
                'timeframe' => '1H',
                'pattern_name' => 'Double Bottom',
                'pattern_start' => Carbon::now()->subHours(20),
                'pattern_end' => Carbon::now()->subHours(5),
                'entry_level' => 1.0950,
                'stop_level' => 1.0920,
                'target_level' => 1.1000,
                'expected_profit' => 0.0050,
                'risk_reward_ratio' => 2.5,
                'status' => 'confirmed',
                'confirmation_at' => Carbon::now()->subHours(5),
                'conditions' => [
                    'double_bottom' => true,
                    'resistance_breakout' => true,
                    'liquidity_sweep' => true,
                    'volume_confirmation' => true,
                ],
            ],
            [
                'symbol' => 'BTCUSD',
                'timeframe' => '4H',
                'pattern_name' => 'Breakout',
                'pattern_start' => Carbon::now()->subHours(48),
                'pattern_end' => Carbon::now()->subHours(10),
                'entry_level' => 65000,
                'stop_level' => 63500,
                'target_level' => 67000,
                'expected_profit' => 2000,
                'risk_reward_ratio' => 1.33,
                'status' => 'forming',
                'conditions' => [
                    'breakout' => true,
                    'break_of_structure' => true,
                ],
            ],
        ];

        foreach ($patterns as $pattern) {
            MarketPattern::create([
                'user_id' => $user->id,
                ...$pattern,
            ]);
        }
    }
}
```

---

## 🔗 INTÉGRATION AVEC SMC

### **Comment market_data → SMC Validation**

```php
// app/Modules/SMC/Services/SMCValidatorService.php

public function validateLiquiditySweep(Trade $trade): bool
{
    // Get market data for trade's symbol & timeframe
    $marketData = MarketData::where('symbol', $trade->symbol)
        ->where('timeframe', $trade->timeframe)
        ->orderBy('timestamp', 'desc')
        ->limit(50)
        ->get();

    // Check if volume >= 75th percentile
    $volumes = $marketData->pluck('volume')->toArray();
    $percentile75 = $this->calculatePercentile($volumes, 75);
    $currentVolume = $marketData->first()->volume;

    // ✅ Liquidity Sweep confirmed by real market data!
    return $currentVolume >= $percentile75;
}
```

### **Comment market_patterns → Trade Recommendations**

```php
// app/Modules/Trading/Services/TradeRecommendationService.php

public function getRecommendedSetups(string $symbol): Collection
{
    return MarketPattern::where('symbol', $symbol)
        ->where('status', 'confirmed')
        ->where('risk_reward_ratio', '>=', 2.0)
        ->orderBy('risk_reward_ratio', 'desc')
        ->get()
        ->map(fn($pattern) => [
            'pattern' => $pattern->pattern_name,
            'entry' => $pattern->entry_level,
            'stop' => $pattern->stop_level,
            'target' => $pattern->target_level,
            'r:r' => $pattern->risk_reward_ratio,
        ]);
}
```

---

## 🚀 IMPLÉMENTATION PRATIQUE

### **Étape 1: Importer des données**

```bash
# Add to routes/console.php
Artisan::command('market:fetch {symbol}', function ($symbol) {
    app(MarketDataService::class)->fetchAndStoreMarketData($symbol);
    $this->info("✅ Market data for $symbol fetched & stored");
})->describe('Fetch market data from API');

# Run:
php artisan market:fetch EURUSD
```

### **Étape 2: Détecter les patterns**

```bash
# Add to routes/console.php
Artisan::command('patterns:detect {symbol}', function ($symbol) {
    app(PatternDetectionService::class)
        ->detectDoubleBottom($symbol);
    app(PatternDetectionService::class)
        ->detectLiquiditySweepReversal($symbol);
    $this->info("✅ Patterns detected for $symbol");
})->describe('Detect market patterns');

# Run:
php artisan patterns:detect EURUSD
```

### **Étape 3: Valider Trades avec Market Data**

```php
// Avant: Validation basée sur Trade data uniquement
// Après: Validation avec vraies données de marché

$trade = Trade::find(58);
$marketData = MarketData::where('symbol', $trade->symbol)
    ->where('timestamp', '>=', $trade->entry_time)
    ->where('timestamp', '<=', $trade->exit_time ?? now())
    ->get();

// ✅ Maintenant on peut valider les conditions SMC réellement!
$analysis = app(SMCValidatorService::class)
    ->validateWithMarketData($trade, $marketData);
```

---

## 📊 Cas d'Usage Complets

### **Use Case 1: Débutant (Alex)**
```
1. Alex crée un trade EURUSD
2. Système cherche market_data pour EURUSD
3. Détecte un Double Bottom dans les patterns
4. Valide les conditions SMC avec vraies données
5. Affiche "Setup haute probabilité basé sur Double Bottom"
```

### **Use Case 2: Professionnel (Sarah)**
```
1. Sarah demande: "Quels setups pour BTCUSD?"
2. Système query: SELECT * FROM market_patterns 
                  WHERE symbol='BTCUSD' AND status='confirmed'
3. Retourne: 3 setups confirmés avec R:R >= 2.0
4. Sarah peut copier les niveaux exactement
```

### **Use Case 3: Coach (Mike)**
```
1. Mike analyse ses traders
2. Compare leurs entrées vs market_patterns recommandées
3. Identifie ceux qui ratent les setups
4. Entraînement ciblé sur pattern recognition
```

---

## ✅ Checklist d'Implémentation

- [ ] Créer les migrations (déjà faites)
- [ ] Créer MarketDataService avec API integration
- [ ] Créer PatternDetectionService
- [ ] Créer seeders pour tester
- [ ] Intégrer market_data dans SMCValidator
- [ ] Ajouter console commands pour fetch/detect
- [ ] Créer une UI pour voir les patterns
- [ ] Mettre à jour Decision Assistant pour suggérer patterns

---

## 🔐 Notes Importantes

1. **market_data** = Données BRUTES du marché (OHLC + Indicateurs)
2. **market_patterns** = Patterns DÉTECTÉS + Niveaux optimaux
3. Les deux sont **user-scoped** (chaque user a ses propres données)
4. **Indexes** sur symbol/timeframe/timestamp pour perfs rapides
5. **Unique constraint** pour éviter les doublons

---

**Status**: ✅ PRÊT À IMPLÉMENTER!
