<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserManagement extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $perPage = 10;
    public $isOpen = false;
    
    // User fields
    public $userId, $name, $email, $password, $rfid_card_id, $role = 'kasir', $image, $photo;
    public $existingPhoto;

    protected $paginationTheme = 'tailwind';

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
        $this->photo = null;
    }

    private function resetInputFields()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->rfid_card_id = '';
        $this->role = 'kasir';
        $this->photo = null;
        $this->existingPhoto = null;
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'rfid_card_id' => 'nullable|unique:users,rfid_card_id,' . $this->userId,
            'role' => 'required|in:admin,kasir,kitchen',
            'photo' => 'nullable|image|max:1024', // Max 1MB
        ];

        if (!$this->userId) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'rfid_card_id' => $this->rfid_card_id ?: null,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        // Handle Photo Upload
        if ($this->photo) {
            // Delete old photo if exists
            if ($this->userId) {
                $user = User::find($this->userId);
                if ($user->image) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $user->image));
                }
            }
            
            $filename = time() . '_' . $this->photo->getClientOriginalName();
            $path = $this->photo->storeAs('users', $filename, 'public');
            $data['image'] = '/storage/' . $path;
        }

        User::updateOrCreate(['id' => $this->userId], $data);

        session()->flash('message', 
            $this->userId ? 'User berhasil diperbarui.' : 'User berhasil ditambahkan.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->rfid_card_id = $user->rfid_card_id;
        $this->role = $user->role;
        $this->existingPhoto = $user->image;
        $this->password = '';

        $this->openModal();
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user->image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->image));
        }
        $user->delete();
        session()->flash('message', 'User berhasil dihapus.');
    }

    public function render()
    {
        $searchTerm = '%' . $this->search . '%';
        
        $users = User::where(function($query) use ($searchTerm) {
            $query->where('name', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm);
        })
        ->latest()
        ->paginate($this->perPage);

        return view('livewire.user-management', [
            'users' => $users
        ])->layout('components.layouts.admin');
    }
}
