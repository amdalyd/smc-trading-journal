<?php

namespace App\Modules\SMC\Dto;

use App\Modules\SMC\Enums\SMCCondition;

class SMCValidationResult
{
    /**
     * @var array<SMCCondition, bool>
     */
    public array $conditions;

    public int $score;

    public bool $allMet;

    public string $summary;

    /**
     * @var array<SMCCondition, string>
     */
    public array $details;

    /**
     * @param array<SMCCondition, bool> $conditions
     * @param array<SMCCondition, string> $details
     */
    public function __construct(
        array $conditions,
        array $details,
        int $score,
        bool $allMet,
        string $summary
    ) {
        $this->conditions = $conditions;
        $this->details = $details;
        $this->score = $score;
        $this->allMet = $allMet;
        $this->summary = $summary;
    }

    public static function createEmpty(): self
    {
        return new self([], [], 0, false, 'No conditions validated');
    }

    public function toArray(): array
    {
        return [
            'conditions' => $this->conditions,
            'score' => $this->score,
            'all_met' => $this->allMet,
            'summary' => $this->summary,
            'details' => $this->details,
        ];
    }
}