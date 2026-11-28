<?php

namespace App\Livewire;

use App\Models\Report;
use App\Services\ReportGeneratorService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReportsManager extends Component
{
    public int $year = 2025;

    public int $quarter = 1;

    public function generateQuarterly(ReportGeneratorService $generator): void
    {
        $generator->generate('quarterly', $this->year, $this->quarter, Auth::user());
        session()->flash('status', "Generated {$this->year} Q{$this->quarter} report.");
    }

    public function generateAnnual(ReportGeneratorService $generator): void
    {
        $generator->generate('annual', $this->year, null, Auth::user());
        session()->flash('status', "Generated {$this->year} annual report.");
    }

    public function render(): View
    {
        return view('livewire.reports-manager', [
            'reports' => Report::with('generator')->latest('id')->limit(50)->get(),
        ])->layout('components.layouts.app', ['title' => 'Reports']);
    }
}
