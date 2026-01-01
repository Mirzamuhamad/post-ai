<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosPage extends Component
{
    public $category = 'Semua Item';
    public $search = '';
    public $cart = [];
    public $payment_method = 'Tunai';
    public $activeNoteId = null;
    public $noteText = '';
    public $customer_name = '';
    public $table_number = '';
    
    public function addToCart($productId)
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $product = Product::find($productId);
            if ($product) {
                $this->cart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float)$product->price,
                    'image' => $product->image,
                    'quantity' => 1,
                    'note' => '',
                ];
            }
        }
    }

    public function removeFromCart($productId)
    {
        if (isset($this->cart[$productId])) {
            if ($this->cart[$productId]['quantity'] > 1) {
                $this->cart[$productId]['quantity']--;
            } else {
                unset($this->cart[$productId]);
            }
        }
    }

    public function deleteFromCart($productId)
    {
        unset($this->cart[$productId]);
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->customer_name = '';
        $this->table_number = '';
    }

    public function selectPayment($method)
    {
        $this->payment_method = $method;
    }

    public function openNote($productId)
    {
        $this->activeNoteId = $productId;
        $this->noteText = $this->cart[$productId]['note'] ?? '';
    }

    public function saveNote()
    {
        if ($this->activeNoteId && isset($this->cart[$this->activeNoteId])) {
            $this->cart[$this->activeNoteId]['note'] = $this->noteText;
        }
        $this->activeNoteId = null;
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang masih kosong.');
            return;
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'invoice_no' => 'TRX-' . time() . rand(10, 99),
                'subtotal' => $this->subtotal,
                'tax' => $this->tax,
                'total' => $this->total,
                'payment_method' => $this->payment_method,
                'status' => 'Selesai',
                'kitchen_status' => 'baru',
                'customer_name' => $this->customer_name ?: 'Pelanggan',
                'table_number' => $this->table_number ?: 'Tanpa Meja',
            ]);

            foreach ($this->cart as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'name' => $item['name'] . ($item['note'] ? ' (' . $item['note'] . ')' : ''),
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
                
                Product::where('id', $item['id'])->decrement('stock', $item['quantity']);
            }

            DB::commit();
            $this->clearCart();
            
            return redirect()->to('/transaction-summary?id=' . $transaction->id);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getFilteredProductsProperty()
    {
        $query = Product::query()->with('category');

        if ($this->category !== 'Semua Item') {
            $query->whereHas('category', function($q) {
                $q->where('name', $this->category);
            });
        }

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return $query->get();
    }

    public function getCategoriesProperty()
    {
        return Category::all();
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function getTaxProperty()
    {
        return $this->subtotal * 0.10;
    }

    public function getTotalProperty()
    {
        return $this->subtotal + $this->tax;
    }

    public function render()
    {
        return view('livewire.pos-page', [
            'filteredProducts' => $this->filteredProducts,
            'categories' => $this->categories,
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'total' => $this->total,
        ])->layout('components.layouts.app');
    }
}
