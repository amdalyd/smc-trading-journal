# SMC Trading Journal - Project Structure Documentation

## 📊 Project Overview
SMC Trading Journal est une application de gestion et d'analyse de trades avec un moteur d'analyse SMC (Smart Money Concepts) déterministe et un assistant d'aide à la décision.

---

## 🏗️ Architecture & Database

### Core Tables
1. **users** - Utilisateurs du système
2. **trades** - Journal des trades
3. **trade_images** - Images associées aux trades
4. **smc_analyses** - Analyses SMC des trades

### Analytics Tables (Nouvelles)
1. **market_data** - Données OHLC du marché
   - Historique des prix
   - Indicateurs techniques (SMA, RSI, MACD, ATR)
   
2. **trading_signals** - Signaux de trading générés
   - Entry/Exit signals
   - Conditions rencontrées
   - Statut d'exécution
   
3. **market_patterns** - Patterns identifiés
   - Formation/confirmation des patterns
   - Niveaux d'entrée/stop/target
   - Analyse SMC associée

---

## 📱 Menu Navigation Structure

### Main Navigation
```
Dashboard (📊)
├── Performance Report
├── SMC Statistics
└── Decision Assistant 🎯

Trades (💼)
├── List
├── Create
├── Edit
└── Close

High Probability (⚡)

Analytics (📈)
├── Performance Report
├── SMC Statistics
└── Decision Assistant 🎯
```

---

## 🎯 Features Implemented

### Phase 1: Deterministic SMC Rules ✅
- [x] 5 conditions SMC (Liquidity Sweep, Break of Structure, Change of Character, FVG, Order Block)
- [x] Règles basées sur statistiques utilisateur (percentiles 75/90)
- [x] Persistance `last_deterministic_analysis_at`
- [x] Réanalyse historique (51 trades)

### Phase 2: Decision Assistant ✅
- [x] Analyse de performance par condition
- [x] Identification des meilleures combinaisons
- [x] Heatmap symbole/condition
- [x] Recommandations intelligentes
- [x] Impact score (0-100) pour chaque condition
- [x] Dashboard avec insights visuels

### Phase 3: Market Data & Signals (Ready)
- [x] Tables `market_data`, `trading_signals`, `market_patterns`
- [x] Modèles Eloquent avec relations
- [x] Scopes prédéfinis (pending, highConfidence, etc.)

---

## 🔄 APIs & Services

### AnalyticsService
```php
// Metrics by condition with win rate, profit, impact score
$data = $analyticsService->getDecisionAssistantData();

// Returns:
// - condition_metrics: Performance par condition
// - best_combinations: Top 5 combos
// - symbol_heatmap: Performance par symbole
// - recommendations: Insights intelligents
```

### AutoSMCAnalysisService
```php
// Analyze individual trade
$analysis = $service->analyzeTrade($trade);

// Reanalyze all trades
$count = $service->reanalyzeAllTrades();

// Get detailed analysis
$details = $service->getDetailedAnalysis($trade);
```

### SMCValidatorService
```php
// Deterministic validation with user stats
$result = $validator->validateTrade($trade);

// User statistics (percentiles, averages)
$stats = $validator->getUserStats($userId);
```

---

## 🛣️ Routes

### Analytics
```
GET  /analytics/performance         → Performance Report
GET  /analytics/smc-statistics      → SMC Statistics + Reanalyze
GET  /analytics/decision-assistant  → Decision Assistant Dashboard
POST /smc/reanalyze-all             → Trigger Reanalysis
```

### Trades
```
GET    /trades                    → List trades
POST   /trades                    → Create trade
GET    /trades/{id}              → View trade
PUT    /trades/{id}              → Update trade
DELETE /trades/{id}              → Delete trade
POST   /trades/{id}/close        → Close trade
POST   /trades/{id}/smc/reanalyze → Reanalyze single trade
GET    /high-probability         → High probability trades
```

---

## 📊 Data Models

### Trade
```php
- id, user_id, symbol, asset_type, direction
- entry_price, entry_time, volume
- exit_price, exit_time
- profit_loss (calculated), profit_loss_percentage (calculated)
- status (open/closed)
- relationships: smcAnalysis, tradeImages
```

### SMCAnalysis
```php
- trade_id
- has_liquidity_sweep, has_break_of_structure, has_change_of_character
- has_fvg, has_order_block
- all_conditions_met, validation_score
- last_deterministic_analysis_at
```

### MarketData
```php
- user_id, symbol, timeframe
- timestamp, open, high, low, close, volume
- sma_20, sma_50, rsi_14, macd, atr_14
```

### TradingSignal
```php
- user_id, trade_id
- symbol, timeframe, direction, signal_type
- price, occurred_at
- conditions_met (json), confidence_score
- status (pending/executed/missed/cancelled)
```

### MarketPattern
```php
- user_id, symbol, timeframe
- pattern_name (Double Bottom, H&S, etc.)
- pattern_start, pattern_end
- entry_level, stop_level, target_level
- expected_profit, risk_reward_ratio
- status, analysis_notes
```

---

## 🎨 Livewire Components

### ReanalyzeAllTrades
- Bouton + confirmation dialog
- Intégré dans SMC Statistics
- Déclenche réanalyse complète

### DecisionInsights
- Affiche top recommendations
- Stats rapides (conditions, combos, symboles)
- Bouton refresh

---

## 🚀 Commands

### Reanalyze All Trades
```bash
php artisan smc:reanalyze-all          # With confirmation
php artisan smc:reanalyze-all --force  # Without confirmation
```

---

## 📈 Metrics & KPIs

### Per Condition
- Win Rate (%)
- Average Profit (%)
- Total Profit
- Profitability Improvement vs baseline
- Impact Score (0-100)

### Per Combination
- Number of trades
- Win rate
- Average profit
- Total profit
- Risk/Reward ratio

### Per Symbol
- Condition performance
- Best performing conditions
- Win rates by condition

---

## 🔐 Authorization & Security

### Policies
- TradePolicy: view/create/update/delete trades
- SMCAnalysisPolicy: view/update analysis

### Middleware
- auth, verified (all protected routes)

---

## 📝 Next Steps (Optional Features)

1. **Market Data Import**
   - CSV upload for historical data
   - API integration (Alpha Vantage, etc.)

2. **Automated Signals**
   - Real-time signal generation
   - Email/SMS notifications

3. **Pattern Recognition**
   - Automatic pattern detection
   - Historical pattern analysis

4. **Advanced Analytics**
   - Equity curve
   - Drawdown analysis
   - Monte Carlo simulations

5. **Tests & CI/CD**
   - Pest/PHPUnit tests
   - GitHub Actions pipeline

---

## 🛠️ Tech Stack

- **Framework**: Laravel 13.x
- **Frontend**: Livewire 4.x, Blade, Tailwind CSS
- **Database**: MySQL 8.0
- **PHP**: 8.4.6
- **Testing**: Pest (ready)

---

**Last Updated**: 22 juillet 2026
**Status**: Option A & B ✅ Complete | Option C Ready for Implementation
