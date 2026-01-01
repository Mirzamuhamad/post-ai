<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $category = 'Semua Kategori';

    protected $paginationTheme = 'tailwind';

    // Modal state and form fields
    public $isOpen = false;
    public $productId, $name, $category_id, $price, $stock, $image;

    protected $rules = [
        'name' => 'required|min:3',
        'category_id' => 'required|exists:categories,id',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|url',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->productId = null;
        $this->name = '';
        $this->category_id = '';
        $this->price = '';
        $this->stock = '';
        $this->image = '';
    }

    public function store()
    {
        $this->validate();

        Product::updateOrCreate(['id' => $this->productId], [
            'name' => $this->name,
            'category_id' => $this->category_id,
            'price' => $this->price,
            'stock' => $this->stock,
            'image' => $this->image,
        ]);

        session()->flash('message', 
            $this->productId ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $id;
        $this->name = $product->name;
        $this->category_id = $product->category_id;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->image = $product->image;

        $this->openModal();
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Produk berhasil dihapus.');
    }

    public function render()
    {
        $query = Product::with('category');

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->category !== 'Semua Kategori') {
            $query->whereHas('category', function($q) {
                $q->where('name', $this->category);
            });
        }

        // Stats
        $totalProducts = Product::count();
        $totalValue = Product::sum(\DB::raw('price * stock'));
        $lowStockCount = Product::where('stock', '<', 10)->count();
        $totalCategories = Category::count();

        return view('livewire.product-list', [
            'products' => $query->latest()->paginate($this->perPage),
            'categories' => Category::all(),
            'stats' => [
                'total_products' => $totalProducts,
                'total_value' => $totalValue,
                'low_stock' => $lowStockCount,
                'categories' => $totalCategories
            ]
        ])->layout('components.layouts.admin');
    }
}
