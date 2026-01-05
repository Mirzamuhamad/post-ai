<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use DB;

class KitchenDisplay extends Component
{
    public $filterStatus = 'semua'; // semua, baru, proses, selesai

    public function setFilter($status)
    {
        $this->filterStatus = $status;
    }

    public function startCooking($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update(['kitchen_status' => 'proses']);
            session()->flash('message', 'Pesanan mulai dimasak.');
        }
    }

    public function markAsDone($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update(['kitchen_status' => 'selesai']);
            session()->flash('message', 'Pesanan selesai dimasak.');
        }
    }

    public function render()
    {
        // Base query: only show transactions with products that need kitchen
        $query = Transaction::with(['details.product.category'])
            ->whereDate('created_at', today())
            ->whereHas('details.product.category', function($q) {
                $q->where('needs_kitchen', true);
            })
            ->orderBy('created_at', 'asc');

        if ($this->filterStatus !== 'semua') {
            $query->where('kitchen_status', $this->filterStatus);
        } else {
            // By default in 'semua', exclude 'diambil' status
            $query->where('kitchen_status', '!=', 'diambil');
        }

        $transactions = $query->get();

        // Get Item Summary (only for active orders: baru & proses)
        // Only include items from categories that need kitchen
        $itemSummary = TransactionDetail::whereHas('transaction', function($q) {
                $q->whereDate('created_at', today())
                  ->whereIn('kitchen_status', ['baru', 'proses']);
            })
            ->whereHas('product.category', function($q) {
                $q->where('needs_kitchen', true);
            })
            ->select('name', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('name')
            ->get();

        // Count for filters - only count transactions with kitchen items
        $baseCountQuery = Transaction::whereDate('created_at', today())
            ->whereHas('details.product.category', function($q) {
                $q->where('needs_kitchen', true);
            });

        $counts = [
            'semua' => (clone $baseCountQuery)->where('kitchen_status', '!=', 'diambil')->count(),
            'baru' => (clone $baseCountQuery)->where('kitchen_status', 'baru')->count(),
            'proses' => (clone $baseCountQuery)->where('kitchen_status', 'proses')->count(),
            'selesai' => (clone $baseCountQuery)->where('kitchen_status', 'selesai')->count(),
        ];

        return view('livewire.kitchen-display', [
            'transactions' => $transactions,
            'itemSummary' => $itemSummary,
            'counts' => $counts,
            'history' => (clone $baseCountQuery)->where('kitchen_status', 'selesai')->latest()->take(10)->get()
        ])->layout('components.layouts.kitchen'); // Reuse admin layout for now or create a blank one?
        // Actually, the template is a full page. I should probably use a blank layout or just return the view.
        // Let's use a blank layout for KDS.
    }
}
