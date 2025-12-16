<?php

namespace App\Livewire;

use App\Models\Envelope;
use App\Models\Income;
use Livewire\Component;

class EnvelopeCard extends Component
{
    public Envelope $envelope;
    public Income $income;

    public $addToEnvelope = 0.00;
    public $deductExpense = 0.00;
    public $lastExpense = 0.00;

    public function addToEnvelopeTransaction()
    {
        if ($this->addToEnvelope <= 0) {
            return;
        }

        $this->envelope->budget += $this->addToEnvelope;
        $this->envelope->save();

        $this->income->amount -= $this->addToEnvelope;
        $this->income->save();
        $this->addToEnvelope = 0.00;


        $this->dispatch('income-updated');
    }

    public function deductExpenseTransaction()
    {
        if ($this->deductExpense <= 0 || $this->deductExpense > $this->envelope->budget) {
            return;
        }

        $this->envelope->budget -= $this->deductExpense;
        $this->envelope->save();
        $this->lastExpense = $this->deductExpense;
        $this->deductExpense = 0.00;
    }

    public function render()
    {
        return view('livewire.envelope-card');
    }
}
