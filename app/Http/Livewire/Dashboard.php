<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Category;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function render()
    {
        $totalRevenue = Transaction::where('status', 'Selesai')->sum('total');
        $totalTransactions = Transaction::where('status', 'Selesai')->count();
        $totalProducts = Product::count();
        $lowStockItems = Product::where('stock', '<', 10)->count();
        
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $topProducts = TransactionDetail::with('product')
            ->select('product_id', 'name', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id', 'name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        $dailySales = Transaction::where('status', 'Selesai')
            ->where('created_at', '>=', now()->subDays(6))
            ->select(DB::raw('CAST(created_at as DATE) as date'), DB::raw('SUM(total) as revenue'))
            ->groupBy(DB::raw('CAST(created_at as DATE)'))
            ->orderBy('date', 'asc')
            ->get();

        return view('livewire.dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'totalProducts' => $totalProducts,
            'lowStockItems' => $lowStockItems,
            'recentTransactions' => $recentTransactions,
            'topProducts' => $topProducts,
            'dailySales' => $dailySales,
        ])->layout('components.layouts.admin');
    }
}
