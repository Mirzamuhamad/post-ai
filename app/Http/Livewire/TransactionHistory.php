<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class TransactionHistory extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $status = 'Semua Status';
    public $payment_method = 'Semua Metode';
    public $date_from;
    public $date_to;
    public $confirmingCancellation = null;

    protected $paginationTheme = 'tailwind';

    public function mount()
    {
        $this->date_from = date('Y-m-d', strtotime('-30 days'));
        $this->date_to = date('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function exportExcel()
    {
        $query = Transaction::with('user')->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where('invoice_no', 'like', '%' . $this->search . '%');
        }

        if ($this->status !== 'Semua Status') {
            $query->where('status', $this->status);
        }

        if ($this->payment_method !== 'Semua Metode') {
            $query->where('payment_method', $this->payment_method);
        }

        if ($this->date_from) {
            $query->whereDate('created_at', '>=', $this->date_from);
        }

        if ($this->date_to) {
            $query->whereDate('created_at', '<=', $this->date_to);
        }

        $transactions = $query->get();

        $filename = "riwayat_transaksi_" . date('Ymd_His') . ".csv";
        $handle = fopen('php://output', 'w');
        
        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No. Invoice', 'Tanggal', 'Kasir', 'Metode', 'Status', 'Total']);

            foreach ($transactions as $trx) {
                fputcsv($file, [
                    $trx->invoice_no,
                    $trx->created_at->format('Y-m-d H:i'),
                    $trx->user->name ?? 'Kasir Default',
                    $trx->payment_method,
                    $trx->status,
                    $trx->total
                ]);
            }
            fclose($file);
        };

        return Response::streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function cancelTransaction($id)
    {
        try {
            DB::beginTransaction();
            
            $transaction = Transaction::with('details')->findOrFail($id);
            
            if ($transaction->status === 'Dibatalkan') {
                session()->flash('error', 'Transaksi sudah dibatalkan sebelumnya.');
                return;
            }

            // Revive stock
            foreach ($transaction->details as $detail) {
                if ($detail->product_id) {
                    Product::where('id', $detail->product_id)->increment('stock', $detail->quantity);
                }
            }

            $transaction->update(['status' => 'Dibatalkan']);

            $this->confirmingCancellation = null;
            DB::commit();
            session()->flash('message', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $query = Transaction::with('user', 'details')->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where('invoice_no', 'like', '%' . $this->search . '%');
        }

        if ($this->status !== 'Semua Status') {
            $query->where('status', $this->status);
        }

        if ($this->payment_method !== 'Semua Metode') {
            $query->where('payment_method', $this->payment_method);
        }

        if ($this->date_from) {
            $query->whereDate('created_at', '>=', $this->date_from);
        }

        if ($this->date_to) {
            $query->whereDate('created_at', '<=', $this->date_to);
        }

        $countQuery = clone $query;
        $totalTransactions = $countQuery->count();

        // Ensure deterministic order for cursor pagination
        $query->orderBy('id', 'desc');

        return view('livewire.transaction-history', [
            'transactions' => $query->cursorPaginate($this->perPage),
            'totalTransactions' => $totalTransactions
        ])->layout('components.layouts.admin');
    }
}
