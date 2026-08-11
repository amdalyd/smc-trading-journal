<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Http\RedirectResponse;

class ReanalyzeAllTrades extends Component
{
    public bool $showConfirm = false;
    public bool $isLoading = false;
    public ?string $message = null;
    public ?string $messageType = null;

    public function toggleConfirm(): void
    {
        $this->showConfirm = !$this->showConfirm;
    }

    public function reanalyze(): RedirectResponse
    {
        return redirect()->route('smc.reanalyze-all');
    }

    public function render()
    {
        return view('livewire.reanalyze-all-trades');
    }
}
