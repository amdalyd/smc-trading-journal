<?php

namespace App\Policies;

use App\Models\User;
use App\Modules\SMC\Models\SMCAnalysis;

class SMCAnalysisPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SMCAnalysis $analysis): bool
    {
        return $user->id === $analysis->trade->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SMCAnalysis $analysis): bool
    {
        return $user->id === $analysis->trade->user_id || $user->isAdmin();
    }
}
