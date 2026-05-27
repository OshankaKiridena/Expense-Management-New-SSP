<?php

namespace App\Livewire;

use Livewire\Component;
use App\Traits\ApiRequestHelper;

class ExpenseSummary extends Component
{
    use ApiRequestHelper;

    /** Selected month/year filter */
    public int $selectedYear;
    public int $selectedMonth;

    /** Data fetched from the API */
    public float $dailyTotal   = 0.0;
    public float $monthlyTotal = 0.0;
    public float $yearlyTotal  = 0.0;

    public array $dailyBreakdown           = [];
    public array $monthlyCategoryBreakdown = [];
    public array $yearlyBreakdown          = [];
    public array $availableYears           = [];

    // -------------------------------------------------------------------------

    public function mount(): void
    {
        if (!auth()->check()) {
            redirect('/user/login');
            return;
        }

        $this->selectedYear  = now()->year;
        $this->selectedMonth = now()->month;

        $this->fetchSummary();
    }

    /**
     * Re-fetch when the user changes year or month filters.
     * Livewire automatically calls this when selectedYear / selectedMonth update.
     */
    public function updatedSelectedYear(): void
    {
        $this->fetchSummary();
    }

    public function updatedSelectedMonth(): void
    {
        $this->fetchSummary();
    }

    // -------------------------------------------------------------------------

    private function fetchSummary(): void
    {
        $response = $this->callApi('GET', '/summary', [
            'year'  => $this->selectedYear,
            'month' => $this->selectedMonth,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            $this->dailyTotal   = (float) ($data['daily_total']   ?? 0);
            $this->monthlyTotal = (float) ($data['monthly_total'] ?? 0);
            $this->yearlyTotal  = (float) ($data['yearly_total']  ?? 0);

            $this->dailyBreakdown           = $data['daily_breakdown']    ?? [];
            $this->monthlyCategoryBreakdown = $data['category_breakdown'] ?? [];
            $this->yearlyBreakdown          = $data['yearly_breakdown']   ?? [];
            $this->availableYears           = $data['available_years']    ?? [now()->year];
        }
    }

    // -------------------------------------------------------------------------

    public function logout(): void
    {
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();
        redirect('/');
    }

    public function render()
    {
        return view('livewire.expense-summary', [
            'dailyTotal'               => $this->dailyTotal,
            'monthlyTotal'             => $this->monthlyTotal,
            'yearlyTotal'              => $this->yearlyTotal,
            'dailyBreakdown'           => collect($this->dailyBreakdown),
            'monthlyCategoryBreakdown' => collect($this->monthlyCategoryBreakdown),
            'yearlyBreakdown'          => collect($this->yearlyBreakdown),
            'availableYears'           => $this->availableYears,
        ]);
    }
}
