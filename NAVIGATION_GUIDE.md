# 🎯 SMC Trading Journal - Navigation & Features Guide

## 📋 Table of Contents
1. [Navigation Structure](#navigation-structure)
2. [Main Features](#main-features)
3. [Database Tables](#database-tables)
4. [How to Use](#how-to-use)
5. [API Endpoints](#api-endpoints)

---

## Navigation Structure

### Top Menu Bar
```
Logo: SMC Trading Journal

Main Navigation:
├── 📊 Dashboard          → Overview with quick stats
├── 💼 Trades            → Trade management
├── ⚡ High Probability   → Best performing setups
└── 📈 Analytics (Dropdown)
    ├── 📊 Performance Report
    ├── 📈 SMC Statistics
    └── 🎯 Decision Assistant (NEW!)
```

### Mobile Menu
Same structure as desktop, with collapsible Analytics section.

---

## Main Features

### 1. Dashboard (📊)
**Path**: `/`

Quick overview with:
- Navigation cards to all main sections
- Key statistics (total trades, win rate, etc.)
- Recent trades list

### 2. Trades Management (💼)
**Path**: `/trades`

- List all trades with filters
- Create new trade with SMC analysis
- Edit/delete trades
- Upload trade images
- View SMC analysis per trade

### 3. High Probability Trades (⚡)
**Path**: `/high-probability`

Automatically filtered trades where all SMC conditions are met.

### 4. Analytics Suite (📈)

#### a) Performance Report
**Path**: `/analytics/performance`

Detailed performance metrics:
- Total profit/loss
- Win rate
- Profit factor
- Sharpe ratio
- Max drawdown
- Best/worst trades

#### b) SMC Statistics
**Path**: `/analytics/smc-statistics`

Condition breakdown with:
- Trade count per condition
- Percentage distribution
- Chart visualization
- 🔄 **Reanalyze All** button

#### c) Decision Assistant (🎯) **[NEW!]**
**Path**: `/analytics/decision-assistant`

AI-powered trading insights:
- **Condition Metrics Table**
  - Win rate per condition
  - Profit analysis
  - Impact score (0-100)
  - Comparison vs conditions not met

- **Best Combinations**
  - Top 5 condition combinations
  - Win rates and profits
  - Trade count

- **Symbol Heatmap**
  - Performance by symbol
  - Condition-specific insights
  - Win rates per symbol/condition

- **Recommendations**
  - Primary entry signals
  - High probability setups
  - Conditions to avoid
  - Data quality alerts

---

## Database Tables

### Core Tables
```sql
users                    -- User accounts
trades                   -- Trading journal
trade_images             -- Trade screenshots
smc_analyses             -- SMC analysis results
```

### Analytics Tables (NEW)
```sql
market_data              -- OHLC prices + indicators
trading_signals          -- Entry/exit signals
market_patterns          -- Identified patterns
```

---

## How to Use

### Creating a Trade
1. Click **💼 Trades** → **Create**
2. Fill in entry/exit details
3. Upload chart images (optional)
4. SMC analysis runs automatically
5. Save trade

### Analyzing Performance
1. Click **📈 Analytics** → **SMC Statistics**
2. View condition breakdown
3. Click **🔄 Reanalyze All** to update with latest rules

### Getting Trading Recommendations
1. Click **📈 Analytics** → **🎯 Decision Assistant**
2. Review **Recommendations** section
3. Check **Condition Metrics** for detailed stats
4. Look at **Best Combinations** for high-probability setups
5. Use **Symbol Heatmap** for symbol-specific insights

### Using the Reanalyze Feature
```
Method 1: Via UI
1. Go to /analytics/smc-statistics
2. Click "🔄 Reanalyze All Trades"
3. Confirm in dialog
4. Wait for completion

Method 2: Via Command Line
$ php artisan smc:reanalyze-all
$ php artisan smc:reanalyze-all --force  # Skip confirmation
```

---

## API Endpoints

### Analytics
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/analytics/performance` | Performance report |
| GET | `/analytics/smc-statistics` | SMC conditions stats |
| GET | `/analytics/decision-assistant` | Decision assistant (NEW!) |
| POST | `/smc/reanalyze-all` | Reanalyze all trades |

### Trades
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/trades` | List trades |
| POST | `/trades` | Create trade |
| GET | `/trades/{id}` | View trade |
| PUT | `/trades/{id}` | Update trade |
| DELETE | `/trades/{id}` | Delete trade |
| POST | `/trades/{id}/smc/reanalyze` | Reanalyze single trade |
| POST | `/trades/{id}/close` | Close trade |
| GET | `/high-probability` | High probability trades |

---

## SMC Conditions Explained

### 1. Liquidity Sweep
When price sweeps through previous liquidity zones before reversing.
- **Win Rate**: Varies by user data
- **Trigger**: High volatility (75/90 percentile)

### 2. Break of Structure (BOS)
Price breaks through previous high/low structure.
- **Win Rate**: Best performing condition
- **Trigger**: Specific price action breakout

### 3. Change of Character (ChoCh)
Price shows aggressive reversal behavior.
- **Win Rate**: Strong reversal indicator
- **Trigger**: Price action reversal

### 4. Fair Value Gap (FVG)
Imbalance between buyers and sellers creating a gap.
- **Win Rate**: Good for fillable gaps
- **Trigger**: Price gap detection

### 5. Order Block
Area where large orders were executed, acting as support/resistance.
- **Win Rate**: Historical support/resistance
- **Trigger**: Previous block detection

---

## Impact Score Explained

**Score Range**: 0-100

How it's calculated:
- **Win Rate** (50%): Higher win rate = higher score
- **Avg Profit** (30%): Positive profit = higher score  
- **Trade Count** (20%): More trades = higher confidence

**Interpretation**:
- 70+: Excellent condition, focus on it
- 50-70: Good condition, consider combining
- 30-50: Moderate condition, use with caution
- <30: Weak condition, avoid or investigate

---

## Decision Assistant Output Example

```
Recommendations:
┌─────────────────────────────────────────────────┐
│ 🎯 Primary Entry Signal                 [HIGH]  │
│ Focus on Break of Structure - it shows          │
│ 56% win rate with 2.5% average profit          │
└─────────────────────────────────────────────────┘

Condition Metrics:
┌──────────────────┬──────────┬──────────┬────────┐
│ Condition        │ Win Rate │ Profit % │ Impact │
├──────────────────┼──────────┼──────────┼────────┤
│ Break of Struct. │ 56%      │ 2.5%     │ [█████] 56 │
│ Fair Value Gap   │ 54%      │ 2.1%     │ [████░] 54 │
│ Liquidity Sweep  │ 48%      │ 1.8%     │ [███░░] 48 │
└──────────────────┴──────────┴──────────┴────────┘

Best Combinations:
┐ Liquidity Sweep + Break of Structure
│ 58% win rate (5 trades) → Recommended!
└

Symbol Heatmap:
     BOS  FVG  ChoCh  LS   OB
EUR  56%  52%  45%   48%  50%
GBP  54%  55%  48%   50%  52%
```

---

## 🔧 Configuration

### Environment Variables
```
APP_NAME=SMC Trading Journal
APP_ENV=production
DB_HOST=localhost
DB_DATABASE=smc_trading_journal
```

### Customization

#### Change Decision Assistant Thresholds
File: `app/Modules/Analytics/Services/AnalyticsService.php`
```php
private function calculateImpactScore($winRate, $avgProfit, $tradeCount)
{
    // Adjust weights here (currently 50%, 30%, 20%)
    $winRateScore = min($winRate, 100) * 0.5;
    // ...
}
```

#### Adjust SMC Rule Parameters
File: `app/Modules/SMC/Services/SMCValidatorService.php`
```php
private function getUserStats($userId)
{
    // vol_75, vol_90, plp_75 percentiles
    // Modify thresholds based on your strategy
}
```

---

## 📊 Key Metrics Reference

### Per Trade
- **Profit/Loss**: Entry/Exit P&L
- **Profit %**: P&L as percentage of entry price
- **Risk/Reward**: Expected vs actual
- **Status**: Open/Closed

### Per Condition
- **Occurrences**: How many trades had condition
- **Win Rate**: % of winning trades with condition
- **Avg Profit**: Average P&L with condition
- **Impact Score**: Overall condition effectiveness

### Per Symbol
- **Best Condition**: Highest win rate
- **Avg Profit**: Average profit per symbol
- **Trade Count**: Total trades on symbol

---

## 🚀 Getting Started

```bash
# Install dependencies
composer install
npm install

# Run migrations
php artisan migrate

# Create test user
php artisan tinker
User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com'])

# Start development server
php artisan serve

# Open browser
http://localhost:8000
```

---

## 📞 Support & Documentation

- **Full Structure**: See `PROJECT_STRUCTURE.md`
- **API Details**: Inline docblocks in service classes
- **Questions**: Check comment blocks in controllers/services

---

**Version**: 1.0 | **Last Updated**: July 22, 2026
