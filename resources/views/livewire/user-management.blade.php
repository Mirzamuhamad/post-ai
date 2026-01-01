<div x-data="{ showImageModal: false, modalImageUrl: '' }" class="flex h-full flex-col overflow-hidden">
    <!-- Header -->
    <header class="h-16 flex items-center justify-between px-8 bg-white border-b border-border-color shrink-0 shadow-sm z-10">
        <div class="hidden md:flex flex-col">
            <h2 class="text-xl font-bold leading-tight text-text-main">Manajemen Pegawai</h2>
            <p class="text-xs text-text-muted mt-0.5">Kelola akun kasir dan kartu akses RFID</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden sm:block">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400" style="font-size: 20px;">search</span>
                <input wire:model.debounce.500ms="search" class="h-10 w-64 rounded-lg border border-slate-200 bg-slate-50 pl-10 pr-4 text-sm text-text-main placeholder-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all font-medium" placeholder="Cari pegawai..." type="text"/>
            </div>
            <button wire:click="create()" class="flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-bold text-white shadow-md shadow-blue-500/20 hover:bg-primary-dark transition-all active:scale-95">
                <span class="material-symbols-outlined">person_add</span>
                <span>Tambah Pegawai</span>
            </button>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 bg-background-light">
        <div class="max-w-[1200px] mx-auto">
            @if (session()->has('message'))
                <div class="mb-4 flex items-center gap-3 rounded-lg bg-emerald-50 px-4 py-3 text-emerald-700 border border-emerald-100 shadow-sm animate-fade-in">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span class="text-sm font-medium">{{ session('message') }}</span>
                </div>
            @endif

            <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white shadow-sm transition-all hover:shadow-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Pegawai</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">RFID Card ID</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-right text-slate-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($users as $user)
                            <tr wire:key="user-row-{{ $user->id }}" class="hover:bg-blue-50/40 transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        @if($user->image)
                                            <div 
                                                @click="modalImageUrl = '{{ asset($user->image) }}'; showImageModal = true"
                                                class="size-10 rounded-full bg-slate-100 border border-slate-200 bg-cover bg-center cursor-pointer hover:ring-2 hover:ring-primary transition-all" 
                                                style="background-image: url('{{ asset($user->image) }}')">
                                            </div>
                                        @else
                                            <div class="size-10 rounded-full bg-primary/5 flex items-center justify-center text-primary border border-primary/10 font-bold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-slate-700">{{ $user->name }}</span>
                                            <span class="text-xs text-slate-400">{{ $user->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    @if($user->rfid_card_id)
                                        <div class="flex items-center gap-2 text-emerald-600">
                                            <span class="material-symbols-outlined text-[18px]">nfc</span>
                                            <span class="text-sm font-mono font-bold">{{ $user->rfid_card_id }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-300 italic">Belum terdaftar</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $roleBadge = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                        if($user->role === 'admin') {
                                            $roleBadge = 'bg-primary/10 text-primary border-primary/20';
                                        } elseif($user->role === 'kitchen') {
                                            $roleBadge = 'bg-orange-100 text-orange-700 border-orange-200';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $roleBadge }} border uppercase tracking-wider">
                                        {{ $user->role === 'kitchen' ? 'Dapur' : ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $user->id }})" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-primary/10 hover:text-primary transition-all">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button wire:click="delete({{ $user->id }})" onclick="confirm('Hapus akun pegawai ini?') || event.stopImmediatePropagation()" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr wire:key="user-empty">
                                <td colspan="4" class="py-16 text-center text-slate-400">Belum ada pegawai.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination Footer same as before ... -->
                <div class="p-4 border-t border-slate-100 bg-slate-50/30">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <select wire:model="perPage" class="h-9 rounded-lg border-slate-200 bg-white text-xs font-bold text-slate-600 focus:border-primary focus:ring-primary">
                                <option value="10">10 Baris</option>
                                <option value="25">25 Baris</option>
                                <option value="50">50 Baris</option>
                            </select>
                            <p class="text-xs text-slate-400 font-medium whitespace-nowrap">
                                Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pegawai
                            </p>
                        </div>
                        <div class="font-medium">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form (User Edit/Create) - existing -->
    @if($isOpen)
    <div wire:key="user-modal-container" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fade-in">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden animate-scale-up">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800">{{ $userId ? 'Edit Pegawai' : 'Tambah Pegawai' }}</h3>
                <button type="button" wire:click="closeModal" class="p-1 text-slate-400 hover:text-slate-600 transition-colors"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <form wire:submit.prevent="store" class="p-6 space-y-4">
                <!-- Foto Upload Section -->
                <div class="flex flex-col items-center gap-3 mb-4">
                    <div class="relative group">
                        <div class="size-24 rounded-full border-4 border-slate-50 overflow-hidden shadow-inner bg-slate-100 flex items-center justify-center">
                            @if($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="size-full object-cover">
                            @elseif($existingPhoto)
                                <img src="{{ asset($existingPhoto) }}" class="size-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-slate-300" style="font-size: 40px;">account_circle</span>
                            @endif
                        </div>
                        <label for="photo-upload" class="absolute bottom-0 right-0 size-8 rounded-full bg-primary text-white flex items-center justify-center shadow-lg cursor-pointer hover:bg-primary-dark transition-all">
                            <span class="material-symbols-outlined text-[18px]">add_a_photo</span>
                            <input id="photo-upload" type="file" wire:model="photo" class="hidden" accept="image/*">
                        </label>
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Unggah Foto Profil</p>
                    @error('photo') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" wire:model.defer="name" class="w-full h-11 px-4 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium" placeholder="Budi S.">
                        @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hak Akses (Role)</label>
                        <select wire:model.defer="role" class="w-full h-11 px-4 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium">
                            <option value="kasir">Kasir</option>
                            <option value="kitchen">Dapur</option>
                            <option value="admin">Admin</option>
                        </select>
                        @error('role') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Email (Username)</label>
                    <input type="email" wire:model.defer="email" class="w-full h-11 px-4 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium" placeholder="budi@swiftpos.com">
                    @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">RFID Card ID</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-emerald-500 material-symbols-outlined">nfc</span>
                        <input type="text" wire:model.defer="rfid_card_id" class="w-full h-11 pl-10 pr-4 rounded-xl border-slate-200 bg-slate-50 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all text-sm font-mono font-bold text-emerald-700" placeholder="UID Kartu">
                    </div>
                    @error('rfid_card_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kata Sandi {{ $userId ? '(Kosongkan jika tidak diganti)' : '' }}</label>
                    <input type="password" wire:model.defer="password" class="w-full h-11 px-4 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium" placeholder="••••••••">
                    @error('password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" wire:click="closeModal" class="flex-1 h-11 rounded-xl text-sm font-bold text-slate-400 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" class="flex-1 h-11 rounded-xl bg-primary text-white text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all disabled:opacity-50">
                        <span wire:loading.remove wire:target="photo, store">Simpan Akun</span>
                        <span wire:loading wire:target="photo, store">Processing...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Image Lightbox Modal -->
    <div 
        x-show="showImageModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @keydown.escape.window="showImageModal = false"
        class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-slate-900/50 backdrop-blur-sm"
        @click="showImageModal = false"
        style="display: none;"
    >
        <!-- Overlay Close Button (Top Right of Screen) -->
        <button 
            @click="showImageModal = false"
            class="absolute top-6 right-6 size-12 flex items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/40 backdrop-blur-md transition-all z-[120]"
        >
            <span class="material-symbols-outlined text-[28px]">close</span>
        </button>

        <div class="relative max-w-2xl max-h-full" @click.stop>
            <img :src="modalImageUrl" class="rounded-2xl shadow-2xl max-h-[75vh] w-auto border-8 border-white">
        </div>
    </div>
</div>
