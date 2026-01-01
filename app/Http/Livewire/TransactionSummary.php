<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Transaction;

class TransactionSummary extends Component
{
    public $transaction;

    public function mount()
    {
        $id = request()->query('id');
        if ($id) {
            $this->transaction = Transaction::with('details')->find($id);
        }
    }

    public function render()
    {
        return view('livewire.transaction-summary')->layout('components.layouts.admin');
    }
}
