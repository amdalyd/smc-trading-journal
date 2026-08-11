# 🏗️ SMC Trading Journal - Architecture Diagram

## 📊 System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                     FRONTEND (Blade + Livewire)                 │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │              Navigation.blade.php                       │    │
│  │  ┌───────────────────────────────────────────────────┐  │    │
│  │  │ Logo   📊Dashboard  💼Trades  ⚡High Prob    │  │    │
│  │  │ 📈Analytics (Dropdown)                      │  │    │
│  │  │   ├─ 📊 Performance                         │  │    │
│  │  │   ├─ 📈 SMC Statistics (+ 🔄 Reanalyze)  │  │    │
│  │  │   └─ 🎯 Decision Assistant [NEW]          │  │    │
│  │  └───────────────────────────────────────────────────┘  │    │
│  └─────────────────────────────────────────────────────────┘    │
│                                                                   │
│  ┌──────────────────────┐  ┌────────────────────┐               │
│  │  Dashboard Page      │  │ Analytics Pages    │               │
│  │  ┌──────────────────┐│  │ ┌────────────────┐ │               │
│  │  │ Navigation Cards ││  │ │ Performance    │ │               │
│  │  │ 4 Quicklinks     ││  │ │ SMC Stats      │ │               │
│  │  │ Recent Trades    ││  │ │ Decision Asst  │ │               │
│  │  │ Dashboard Stats  ││  │ └────────────────┘ │               │
│  │  └──────────────────┘│  │ [Livewire]         │               │
│  └──────────────────────┘  └────────────────────┘               │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐    │
│  │         Livewire Components                             │    │
│  │  - ReanalyzeAllTrades (confirmation dialog)            │    │
│  │  - DecisionInsights (quick stats + refresh)            │    │
│  │  - DashboardStats (trade metrics)                       │    │
│  │  - TradeList (paginated trades)                         │    │
│  │  - TradeForm (create/edit + upload)                     │    │
│  └─────────────────────────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────────┘
                            ↑        ↑        ↑
                   HTTP Requests / Livewire Calls
                            ↓        ↓        ↓
┌─────────────────────────────────────────────────────────────────┐
│                  BACKEND (Controllers + Services)                │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────────┐  ┌──────────────────────────────────┐    │
│  │   Controllers    │  │    Services (Business Logic)    │    │
│  │                  │  │                                  │    │
│  │ • Analytics      │→ │ • AnalyticsService               │    │
│  │ • TradeController│  │   - getDashboardData()           │    │
│  │ • SMCAnalysis    │  │   - getPerformanceReport()       │    │
│  │                  │  │   - getSMCStatistics()           │    │
│  │                  │  │   - getDecisionAssistantData() ★ │    │
│  │                  │  │   - calculateImpactScore()       │    │
│  │                  │  │                                  │    │
│  │                  │→ │ • AutoSMCAnalysisService         │    │
│  │                  │  │   - analyzeTrade()               │    │
│  │                  │  │   - reanalyzeAllTrades()         │    │
│  │                  │  │   - getDetailedAnalysis()        │    │
│  │                  │  │                                  │    │
│  │                  │→ │ • SMCValidatorService            │    │
│  │                  │  │   - validateTrade()              │    │
│  │                  │  │   - getUserStats()               │    │
│  │                  │  │                                  │    │
│  │                  │→ │ • TradeService                   │    │
│  │                  │  │   - getTotalTrades()             │    │
│  │                  │  │   - getStats()                   │    │
│  │                  │  │                                  │    │
│  └──────────────────┘  └──────────────────────────────────┘    │
│                                                                   │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │              Command (Artisan)                           │  │
│  │  • ReanalyzeAllTrades (php artisan smc:reanalyze-all)  │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                            ↑        ↑        ↑
                   ORM Queries / Model Relationships
                            ↓        ↓        ↓
┌─────────────────────────────────────────────────────────────────┐
│                    ELOQUENT MODELS (ORM)                         │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  User (extends Authenticatable)                                 │
│  ├─ id, name, email, password                                   │
│  ├─ Relations:                                                  │
│  │  ├─ hasMany('trades')                                        │
│  │  ├─ hasMany('marketData')  [NEW]                             │
│  │  ├─ hasMany('tradingSignals')  [NEW]                         │
│  │  └─ hasMany('marketPatterns')  [NEW]                         │
│                                                                   │
│  Trade                                                           │
│  ├─ id, user_id, symbol, direction, volume                      │
│  ├─ entry_price, entry_time, exit_price, exit_time              │
│  ├─ profit_loss (calculated), profit_loss_percentage (calculated)│
│  ├─ status (open|closed)                                        │
│  ├─ Relations:                                                  │
│  │  ├─ belongsTo('user')                                        │
│  │  ├─ hasOne('smcAnalysis')                                    │
│  │  ├─ hasMany('tradeImages')                                   │
│  │  └─ hasMany('tradingSignals')  [NEW]                         │
│                                                                   │
│  SMCAnalysis                                                     │
│  ├─ id, trade_id                                                │
│  ├─ has_liquidity_sweep, has_break_of_structure, ...            │
│  ├─ all_conditions_met, validation_score                        │
│  ├─ last_deterministic_analysis_at  [NEW]                       │
│  └─ belongsTo('trade')                                          │
│                                                                   │
│  MarketData [NEW]                                               │
│  ├─ id, user_id, symbol, timeframe                              │
│  ├─ timestamp, open, high, low, close, volume                   │
│  ├─ sma_20, sma_50, rsi_14, macd, atr_14                        │
│  └─ belongsTo('user')                                           │
│                                                                   │
│  TradingSignal [NEW]                                            │
│  ├─ id, user_id, trade_id                                       │
│  ├─ symbol, timeframe, direction, signal_type                   │
│  ├─ price, occurred_at, conditions_met (JSON)                   │
│  ├─ confidence_score, status, executed_at                       │
│  ├─ Relations:                                                  │
│  │  ├─ belongsTo('user')                                        │
│  │  └─ belongsTo('trade')                                       │
│                                                                   │
│  MarketPattern [NEW]                                            │
│  ├─ id, user_id                                                 │
│  ├─ symbol, timeframe, pattern_name                             │
│  ├─ pattern_start, pattern_end                                  │
│  ├─ entry_level, stop_level, target_level                       │
│  ├─ expected_profit, risk_reward_ratio                          │
│  ├─ status, confirmation_at, conditions (JSON)                  │
│  └─ belongsTo('user')                                           │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
                            ↑        ↑        ↑
                   Database Queries (Eloquent/MySQL)
                            ↓        ↓        ↓
┌─────────────────────────────────────────────────────────────────┐
│                    MYSQL DATABASE (5 Core + 3 New)               │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Core Tables (Existing)                                         │
│  ├─ users (id, name, email, password)                           │
│  ├─ trades (id, user_id, symbol, direction, volume, ...)        │
│  ├─ trade_images (id, trade_id, path, url)                      │
│  └─ smc_analyses (id, trade_id, has_*, all_conditions, ...)      │
│                                                                   │
│  Analytics Tables [NEW]                                         │
│  ├─ market_data                                                 │
│  │  └─ Indexes: (user_id, symbol, timeframe, timestamp)         │
│  ├─ trading_signals                                             │
│  │  └─ Indexes: (user_id, symbol, timeframe)                    │
│  └─ market_patterns                                             │
│     └─ Indexes: (user_id, symbol, timeframe)                    │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📡 Data Flow - Decision Assistant Example

```
User Click: /analytics/decision-assistant
        ↓
AnalyticsController::decisionAssistant()
        ↓
AnalyticsService::getDecisionAssistantData()
        ├─ Loop SMCCondition::all()
        ├─ Query trades WHERE condition = true/false
        ├─ Calculate metrics (win rate, profit, impact)
        ├─ Calculate combinations (2-condition)
        ├─ Generate symbol heatmap
        └─ Generate recommendations
        ↓
Return array with:
├─ condition_metrics (5 conditions × 11 fields)
├─ best_combinations (top 5)
├─ symbol_heatmap (by symbol)
└─ recommendations (auto-generated)
        ↓
View::render(['data' => $data])
        ↓
Blade Template (decision-assistant.blade.php)
├─ Livewire Component (decision-insights)
├─ Recommendations Cards
├─ Condition Metrics Table
├─ Best Combinations Cards
└─ Symbol Heatmap Tables
        ↓
Browser Display (HTML + CSS + JavaScript)
```

---

## 🔄 Routes & Request Flow

```
┌────────────────────────────────────────────────────────┐
│                  INCOMING REQUESTS                      │
└────────────────────────────────────────────────────────┘

GET /
    └─→ AnalyticsController@dashboard
        └─→ AnalyticsService@getDashboardData()
            └─→ analytics/dashboard.blade.php

GET /analytics/performance
    └─→ AnalyticsController@performance
        └─→ AnalyticsService@getPerformanceReport()
            └─→ analytics/performance.blade.php

GET /analytics/smc-statistics
    └─→ AnalyticsController@smcStatistics
        └─→ AnalyticsService@getSMCStatistics()
            └─→ analytics/smc-statistics.blade.php
                └─→ Livewire: ReanalyzeAllTrades

POST /smc/reanalyze-all
    └─→ SMCAnalysisController@reanalyzeAll()
        └─→ AutoSMCAnalysisService@reanalyzeAllTrades()
            └─→ Database update (51 trades)
                └─→ Redirect to smc-statistics (+ success message)

GET /analytics/decision-assistant [NEW]
    └─→ AnalyticsController@decisionAssistant()
        └─→ AnalyticsService@getDecisionAssistantData()
            ├─→ getConditionMetrics()
            ├─→ getBestConditionCombinations()
            ├─→ getSymbolConditionHeatmap()
            └─→ generateRecommendations()
                └─→ analytics/decision-assistant.blade.php
                    └─→ Livewire: DecisionInsights

GET /trades
    └─→ TradeController@index
        └─→ TradeService@listTrades()
            └─→ livewire/trade-list.blade.php

POST /trades
    └─→ TradeController@store
        └─→ TradeService@createTrade()
            └─→ AutoSMCAnalysisService@analyzeTrade()
                └─→ Database create (trade + smc_analysis)
                    └─→ Redirect to trades.show

GET /high-probability
    └─→ SMCAnalysisController@highProbabilityTrades()
        └─→ AutoSMCAnalysisService@getHighProbabilityTrades()
            └─→ smc/analysis/high-probability.blade.php
```

---

## 🎯 Impact Score Calculation

```
For each SMC Condition:

┌──────────────────────────────────────────────────┐
│  Trades with Condition = TRUE                    │
│  ├─ Count: tradesWithCondition                   │
│  ├─ Wins: tradesWithCondition.where(profit > 0) │
│  ├─ Win Rate: wins / total * 100                 │
│  ├─ Avg Profit: sum(profit) / count              │
│  └─ Total Profit: sum(profit)                    │
└──────────────────────────────────────────────────┘

┌──────────────────────────────────────────────────┐
│  Impact Score (0-100)                            │
│                                                   │
│  = (winRate * 50%)                              │
│    + max(0, avgProfit) * 30%                     │
│    + (min(tradeCount/10, 1) * 100) * 20%        │
└──────────────────────────────────────────────────┘

Example:
- Win Rate: 55% → 27.5 points (50%)
- Avg Profit: 2.5% → 0.75 points (30%)
- Trade Count: 10 → 20 points (20%)
─────────────────────────────
Total Impact Score: 48.25 ≈ 48
```

---

## 📊 Decision Flow

```
User visits /analytics/decision-assistant
        ↓
System loads trade history for user
        ↓
┌─ Analyze each condition
│  ├─ Liquidity Sweep
│  ├─ Break of Structure (BOS) ← Usually highest score
│  ├─ Change of Character (ChoCh)
│  ├─ Fair Value Gap (FVG)
│  └─ Order Block
├─ Sort by Impact Score (descending)
        ↓
┌─ Find best 2-condition combinations
│  ├─ Analyze all combinations
│  ├─ Calculate win rate for each
│  └─ Return top 5
        ↓
┌─ Build symbol heatmap
│  ├─ For each symbol
│  ├─ For each condition
│  └─ Calculate metrics
        ↓
┌─ Generate recommendations
│  ├─ IF top condition > 50 score → Recommend as primary
│  ├─ IF combo win rate > 60% → Recommend setup
│  ├─ IF worst condition < 40% → Caution warning
│  └─ IF trade count < 10 → Data quality alert
        ↓
Display to user:
├─ Recommendations (priority: HIGH, MEDIUM, LOW)
├─ Condition Metrics (table + impact bar)
├─ Best Combinations (cards)
└─ Symbol Heatmap (detailed breakdown)
```

---

## 🛡️ Security & Authorization

```
All Routes Protected by:
├─ auth middleware (user must be logged in)
├─ verified middleware (email must be verified)
└─ Model policies (TradePolicy, SMCAnalysisPolicy)

Reanalyze Protected by:
├─ Livewire confirmation dialog (frontend)
├─ POST endpoint with CSRF token (backend)
└─ Optional CLI confirmation (--force flag)

Data Isolation:
├─ All queries filtered by auth()->id()
├─ User can only see their own trades
├─ User can only see their own analytics
└─ No cross-user data leakage
```

---

## 📈 Performance Considerations

```
Large datasets (100+ trades):
├─ Decision Assistant uses chunkById() for reanalysis
├─ Heatmap limited to ~10 symbols
├─ Top combinations limited to top 5
└─ Indexes on (user_id, symbol, timeframe, timestamp)

Query Optimization:
├─ Wherehas() for filtered aggregations
├─ Select specific columns only
├─ Use eager loading (with())
└─ Cache decision data if >100 trades
```

---

**Last Updated**: 22 juillet 2026
**Version**: 1.0
**Status**: ✅ Ready for Production
