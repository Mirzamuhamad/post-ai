<div class="flex h-full flex-col overflow-hidden">
    <!-- Header -->
    <header class="h-16 flex items-center justify-between px-8 bg-white border-b border-border-color shrink-0 shadow-sm z-10">
        <div class="hidden md:flex flex-col">
            <h2 class="text-xl font-bold leading-tight text-text-main">Manajemen Kategori</h2>
            <p class="text-xs text-text-muted mt-0.5">Kelola kategori produk untuk POS</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden sm:block">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400" style="font-size: 20px;">search</span>
                <input wire:model.debounce.500ms="search" class="h-10 w-64 rounded-lg border border-slate-200 bg-slate-50 pl-10 pr-4 text-sm text-text-main placeholder-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all font-medium" placeholder="Cari kategori..." type="text"/>
            </div>
            <button wire:click="create()" class="flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-bold text-white shadow-md shadow-blue-500/20 hover:bg-primary-dark transition-all active:scale-95">
                <span class="material-symbols-outlined">add</span>
                <span>Tambah</span>
            </button>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 bg-background-light">
        <div class="max-w-[1000px] mx-auto">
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
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Kategori</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Deskripsi</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-center text-slate-400">Status Dapur</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-center text-slate-400">Jumlah Produk</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-right text-slate-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($categories as $cat)
                            <tr class="hover:bg-blue-50/40 transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="size-10 rounded-xl bg-primary/5 flex items-center justify-center text-primary border border-primary/10">
                                            <span class="material-symbols-outlined font-fill">category</span>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700">{{ $cat->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="text-sm text-slate-500 line-clamp-1 truncate max-w-[200px]">{{ $cat->description ?: '-' }}</p>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($cat->needs_kitchen)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">
                                            <span class="material-symbols-outlined text-[14px]">skillet</span>
                                            Perlu Dapur
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="material-symbols-outlined text-[14px]">block</span>
                                            Tidak Perlu
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $cat->products_count }} Item
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $cat->id }})" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-primary/10 hover:text-primary transition-all">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button wire:click="delete({{ $cat->id }})" onclick="confirm('Hapus kategori ini? Produk di dalamnya akan terpengaruh.') || event.stopImmediatePropagation()" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-[48px] text-slate-200">category</span>
                                        <p class="text-sm font-medium text-slate-400">Tidak ada kategori ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100 bg-slate-50/30">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <select wire:model="perPage" class="h-9 rounded-lg border-slate-200 bg-white text-xs font-bold text-slate-600 focus:border-primary focus:ring-primary">
                                <option value="10">10 Baris</option>
                                <option value="25">25 Baris</option>
                                <option value="50">50 Baris</option>
                            </select>
                            <p class="text-xs text-slate-400 font-medium whitespace-nowrap">
                                Menampilkan {{ $categories->firstItem() ?? 0 }} - {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
                            </p>
                        </div>
                        <div class="font-medium">
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    @if($isOpen)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fade-in">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden animate-scale-up">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800">{{ $categoryId ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
                <button wire:click="closeModal" class="p-1 text-slate-400 hover:text-slate-600 transition-colors"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <form wire:submit.prevent="store" class="p-6 space-y-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</label>
                    <input type="text" wire:model.defer="name" class="w-full h-11 px-4 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium @error('name') border-red-500 @enderror" placeholder="Contoh: Minuman Dingin">
                    @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Deskripsi (Opsional)</label>
                    <textarea wire:model.defer="description" rows="3" class="w-full px-4 py-3 rounded-xl border-slate-200 bg-slate-50 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm font-medium" placeholder="Tentang kategori ini..."></textarea>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status Dapur</label>
                    <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <input type="checkbox" wire:model.defer="needs_kitchen" id="needs_kitchen" class="size-5 rounded border-slate-300 text-primary focus:ring-primary focus:ring-offset-0 cursor-pointer">
                        <label for="needs_kitchen" class="flex-1 cursor-pointer">
                            <span class="text-sm font-bold text-slate-700">Produk dalam kategori ini perlu dimasak di dapur</span>
                            <p class="text-xs text-slate-500 mt-0.5">Jika dicentang, pesanan akan muncul di Kitchen Display System</p>
                        </label>
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" wire:click="closeModal" class="flex-1 h-11 rounded-xl text-sm font-bold text-slate-400 hover:bg-slate-50 transition-all">Batal</button>
                    <button type="submit" class="flex-1 h-11 rounded-xl bg-primary text-white text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
