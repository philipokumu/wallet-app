<?php

namespace App\Livewire;

use App\Models\Envelope;
use App\Models\Income;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class BudgetDashboard extends Component
{
    public Income $income;
    public $incomeAmount = 0.00;
    public $addIncome = 0.00;

    public Collection $envelopes;

    public function mount()
    {
        $this->income = $this->getIncome();
        $this->incomeAmount = $this->income?->amount ?? 0.00;
        $this->envelopes = Envelope::get();
    }

    public function addIncomeTransaction()
    {
        if ($this->addIncome <= 0) {
            return;
        }

        $this->income->amount += $this->addIncome;
        $this->income->save();

        $this->incomeAmount = $this->income->amount;
        $this->addIncome = 0.00;
    }

    #[On('income-updated')] 
    public function updateIncomeAmount()
    {
        $this->incomeAmount = $this->getIncome()->amount;
    }

    private function getIncome(): Income
    {
        return Income::first();
    }

    public function render()
    {
        return view('livewire.budget-dashboard');
    }
}
