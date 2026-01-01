<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class CategoryList extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $isOpen = false;
    public $categoryId, $name, $description, $needs_kitchen = false;

    protected $paginationTheme = 'tailwind';

    protected $rules = [
        'name' => 'required|min:3|unique:categories,name',
        'description' => 'nullable|string',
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
        $this->resetValidation();
    }

    private function resetInputFields()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->description = '';
        $this->needs_kitchen = false;
    }

    public function store()
    {
        $rules = $this->rules;
        if ($this->categoryId) {
            $rules['name'] = 'required|min:3|unique:categories,name,' . $this->categoryId;
        }
        $this->validate($rules);

        Category::updateOrCreate(['id' => $this->categoryId], [
            'name' => $this->name,
            'description' => $this->description,
            'needs_kitchen' => $this->needs_kitchen,
        ]);

        session()->flash('message', 
            $this->categoryId ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->needs_kitchen = (bool) $category->needs_kitchen;

        $this->openModal();
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        session()->flash('message', 'Kategori berhasil dihapus.');
    }

    public function render()
    {
        $categories = Category::where('name', 'like', '%' . $this->search . '%')
            ->withCount('products')
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.category-list', [
            'categories' => $categories
        ])->layout('components.layouts.admin');
    }
}
