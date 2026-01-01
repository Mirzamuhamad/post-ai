<div class="flex h-full flex-col overflow-hidden">
    <!-- Header -->
    <header class="flex h-16 items-center justify-between border-b border-border-color bg-surface px-6 shadow-sm z-10 shrink-0">
        <div class="hidden md:flex flex-col">
            <h2 class="text-xl font-bold leading-tight text-text-main">Inventaris Produk</h2>
            <p class="text-xs text-text-muted mt-0.5">Kelola katalog, stok, dan harga</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-text-muted hover:bg-white hover:text-primary transition-all">
                <span class="material-symbols-outlined" style="font-size: 20px;">notifications</span>
            </button>
        </div>
    </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 bg-background-light">
        <!-- Stat Cards -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-border-color bg-surface p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Total Produk</p>
                        <p class="text-2xl font-black text-text-main">{{ number_format($stats['total_products']) }}</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-border-color bg-surface p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Nilai Stok</p>
                        <p class="text-2xl font-black text-text-main">Rp {{ number_format($stats['total_value'] / 1000000, 1) }}jt</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-border-color bg-surface p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <span class="material-symbols-outlined">warning</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Stok Rendah</p>
                        <p class="text-2xl font-black text-text-main">{{ $stats['low_stock'] }} <span class="text-sm font-bold text-orange-400">Item</span></p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-border-color bg-surface p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <span class="material-symbols-outlined">category</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Kategori</p>
                        <p class="text-2xl font-black text-text-main">{{ $stats['categories'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
                <div class="mb-4 flex items-center gap-3 rounded-lg bg-emerald-50 px-4 py-3 text-emerald-700 border border-emerald-100 shadow-sm animate-fade-in">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span class="text-sm font-medium">{{ session('message') }}</span>
                </div>
            @endif

            <div class="mb-6 flex flex-col gap-4 rounded-xl border border-border-color bg-surface p-5 shadow-sm md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap items-center gap-3 flex-1">
                    <div class="relative min-w-[200px] flex-1">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-slate-400">search</span>
                        <input wire:model.debounce.500ms="search" class="h-11 w-full rounded-lg border border-slate-200 bg-slate-50 pl-10 text-sm text-text-main placeholder-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Cari nama produk..." type="text"/>
                    </div>
                    <div class="relative min-w-[150px]">
                        <select wire:model="category" class="h-11 w-full appearance-none rounded-lg border border-slate-200 bg-slate-50 px-4 pr-10 text-sm font-medium text-text-main focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
                            <option>Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-slate-500">expand_more</span>
                    </div>
                    <button wire:click="create()" class="flex h-11 items-center gap-2 rounded-lg bg-primary px-6 text-sm font-bold text-white shadow-md shadow-blue-500/20 hover:bg-primary-dark transition-all active:scale-95">
                        <span class="material-symbols-outlined">add</span>
                        <span>Tambah Produk</span>
                    </button>
                </div>
            </div>

            <div class="rounded-xl border border-border-color bg-surface shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-border-color text-xs uppercase text-text-muted font-bold tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Produk</th>
                                <th class="px-6 py-4">SKU</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Stok</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($products as $product)
                            <tr class="group hover:bg-secondary/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-12 w-12 flex-shrink-0 rounded-lg bg-slate-100 border border-slate-200 bg-center bg-cover shadow-sm bg-no-repeat" style='background-image: url("{{ $product->image ?: 'https://via.placeholder.com/150?text=No+Image' }}");'></div>
                                        <div>
                                            <p class="font-semibold text-text-main text-base">{{ $product->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-500">PROD-{{ $product->id }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">{{ $product->category->name }}</span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-text-main">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1.5 w-24">
                                        <span class="text-xs font-semibold text-text-main">{{ $product->stock }} <span class="text-slate-400 font-normal">tersedia</span></span>
                                        <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full {{ $product->stock < 10 ? 'bg-red-500' : 'bg-emerald-500' }}" style="width: {{ min($product->stock, 100) }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $product->id }})" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-primary/10 hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                                        </button>
                                        <button wire:click="delete({{ $product->id }})" onclick="confirm('Yakin ingin menghapus produk ini?') || event.stopImmediatePropagation()" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-red-500/10 hover:text-red-500 transition-colors">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-text-muted">Tidak ada produk ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-border-color bg-slate-50">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <select wire:model="perPage" class="h-9 rounded-lg border-slate-200 bg-white text-xs font-bold text-slate-600 focus:border-primary focus:ring-primary">
                                <option value="10">10 Baris</option>
                                <option value="25">25 Baris</option>
                                <option value="50">50 Baris</option>
                                <option value="100">100 Baris</option>
                            </select>
                            <p class="text-xs text-slate-400 font-medium whitespace-nowrap">
                                Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
                            </p>
                        </div>
                        <div class="font-medium">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @if($isOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4 py-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" wire:click="closeModal()"></div>
        
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl transition-all transform animate-scale-up">
            <div class="flex items-center justify-between border-b p-6">
                <h3 class="text-xl font-bold text-text-main" id="modal-title">
                    {{ $productId ? 'Ubah Produk' : 'Tambah Produk Baru' }}
                </h3>
                <button wire:click="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form wire:submit.prevent="store()">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-text-main mb-1.5">Nama Produk</label>
                        <input wire:model="name" type="text" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary shadow-sm" placeholder="Contoh: Kopi Gula Aren">
                        @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-text-main mb-1.5">Kategori</label>
                            <select wire:model="category_id" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary shadow-sm">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-text-main mb-1.5">Stok Awal</label>
                            <input wire:model="stock" type="number" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary shadow-sm" placeholder="0">
                            @error('stock') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-text-main mb-1.5">Harga (Rp)</label>
                        <input wire:model="price" type="number" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary shadow-sm" placeholder="0">
                        @error('price') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-text-main mb-1.5">URL Gambar</label>
                        <input wire:model="image" type="text" class="w-full rounded-lg border-slate-200 focus:border-primary focus:ring-primary shadow-sm" placeholder="https://...">
                        @error('image') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                
                <div class="flex items-center justify-end gap-3 rounded-b-2xl border-t bg-slate-50 p-6">
                    <button type="button" wire:click="closeModal()" class="rounded-lg px-4 py-2 text-sm font-bold text-text-muted hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="rounded-lg bg-primary px-6 py-2 text-sm font-bold text-white shadow-md shadow-blue-500/20 hover:bg-primary-dark transition-all">
                        {{ $productId ? 'Perbarui Produk' : 'Simpan Produk' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
