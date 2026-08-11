<?php

namespace App\Console\Commands;

use App\Modules\SMC\Services\AutoSMCAnalysisService;
use Illuminate\Console\Command;

class ReanalyzeAllTrades extends Command
{
    protected $signature = 'smc:reanalyze-all {--force : Skip confirmation}';
    protected $description = 'Re-analyze all trades with deterministic SMC rules and update decision data';

    public function __construct(private AutoSMCAnalysisService $service)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!$this->option('force')) {
            if (!$this->confirm('This will reanalyze all trades. This may take a while. Continue?')) {
                $this->info('Operation cancelled.');
                return self::FAILURE;
            }
        }

        $this->info('Starting reanalysis of all trades...');
        $bar = $this->output->createProgressBar(0);
        $bar->start();

        try {
            $count = $this->service->reanalyzeAllTrades();
            $bar->finish();
            $this->newLine();
            $this->info("✅ Successfully reanalyzed $count trades!");
            $this->info('All analyses are now up-to-date with deterministic SMC rules.');
            
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error("❌ Error during reanalysis: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
