<div class="h-full flex flex-col" x-data="{ showLogoutModal: false }">
    <!-- Header -->
    <header class="shrink-0 flex items-center justify-between border-b border-border-light px-6 py-3 bg-surface-white z-20 shadow-sm">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="size-8 text-primary bg-primary-light rounded-lg p-1">
                    <svg fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z"></path>
                        <path d="M2 17L12 22L22 17"></path>
                        <path d="M2 12L12 17L22 12"></path>
                    </svg>
                </div>
                <h1 class="text-lg font-bold tracking-tight text-primary">Terminal POS 01</h1>
            </div>
            <label class="flex items-center relative group w-64 lg:w-96 transition-all duration-300">
                <span class="absolute left-3 text-primary material-symbols-outlined">search</span>
                <input wire:model.debounce.300ms="search" class="w-full bg-primary-light border-transparent rounded-lg py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary focus:bg-white placeholder:text-blue-300 text-text-main transition-colors" placeholder="Cari produk..." type="text"/>
            </label>
        </div>
        <div class="flex items-center gap-4">
            @if(auth()->user()->role === 'admin')
            <a href="/dashboard" class="flex h-10 w-10 items-center justify-center rounded-lg hover:bg-slate-100 transition-colors" title="Admin Panel">
                <span class="material-symbols-outlined">admin_panel_settings</span>
            </a>
            <div class="h-6 w-px bg-border-light mx-2"></div>
            @endif
            
            <div @click="showLogoutModal = true" class="flex items-center gap-3 hover:bg-red-50 p-1.5 pr-3 rounded-full transition-colors group cursor-pointer">
                <div class="size-8 rounded-full bg-cover bg-center ring-2 ring-primary/20 group-hover:ring-red-500 transition-all" style='background-image: url("{{ auth()->user()->image ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}");'></div>
                <div class="hidden lg:block text-left">
                    <p class="text-sm font-medium leading-none text-text-main group-hover:text-red-600">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>
    </header>

    @if(session()->has('error'))
    <div class="absolute top-20 right-6 z-[60] max-w-sm animate-fade-in">
        <div class="bg-red-600 text-white px-4 py-3 rounded-xl shadow-2xl flex items-center gap-3">
            <span class="material-symbols-outlined">warning</span>
            <p class="text-xs font-bold">{{ session('error') }}</p>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto flex size-6 items-center justify-center rounded-full hover:bg-white/20 transition-colors">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
    </div>
    @endif

    <main class="flex flex-1 overflow-hidden">
        <section class="flex flex-col flex-1 bg-background-light overflow-hidden relative">
            <!-- Categories -->
            <div class="shrink-0 h-16 flex items-center px-6 overflow-x-auto scrollbar-hide whitespace-nowrap border-b border-border-light bg-surface-white/80 backdrop-blur-sm z-10 sticky top-0">
                <div class="flex gap-3">
                    <button wire:click="$set('category', 'Semua Item')" class="px-5 py-2 rounded-full text-sm font-medium transition-all {{ $category === 'Semua Item' ? 'bg-primary text-white shadow-md' : 'bg-surface-white text-text-secondary border border-border-light hover:border-primary' }}">
                        Semua Item
                    </button>
                    @foreach($categories as $cat)
                        <button wire:click="$set('category', '{{ $cat->name }}')" class="px-5 py-2 rounded-full text-sm font-medium transition-all {{ $category === $cat->name ? 'bg-primary text-white shadow-md' : 'bg-surface-white text-text-secondary border border-border-light hover:border-primary' }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1 overflow-y-auto p-6 bg-slate-50/50">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @forelse($filteredProducts as $product)
                        <div wire:click="addToCart({{ $product['id'] }})" class="group flex flex-col bg-surface-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer border border-border-light">
                            <!-- Image Section -->
                            <div class="aspect-[4/3] w-full bg-slate-100 relative overflow-hidden">
                                <img src="{{ $product['image'] ?: 'https://via.placeholder.com/300x225?text=' . urlencode($product['name']) }}" 
                                     alt="{{ $product['name'] }}"
                                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                            </div>
                            <!-- Info Section -->
                            <div class="p-3 flex flex-col gap-1">
                                <h3 class="text-xs font-bold text-text-main line-clamp-2 min-h-[32px] group-hover:text-primary transition-colors leading-tight">{{ $product['name'] }}</h3>
                                <p class="text-primary font-black text-sm">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center py-20 text-slate-300">
                            <span class="material-symbols-outlined text-6xl">inventory_2</span>
                            <p class="mt-2 font-medium">Produk tidak tersedia</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Cart Sidebar -->
        <aside class="w-[350px] xl:w-[400px] bg-surface-white border-l border-border-light flex flex-col shadow-xl z-30 shrink-0">
            <div class="h-16 px-5 border-b border-border-light flex justify-between items-center bg-white shadow-sm z-10 shrink-0">
                <h2 class="text-sm font-bold text-text-main">Pesanan Saat Ini</h2>
                <button wire:click="clearCart" class="p-1.5 text-text-secondary hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[20px]">delete_sweep</span>
                </button>
            </div>

            <div class="px-4 py-3 bg-white border-b border-slate-100 space-y-2">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <span class="absolute left-2.5 top-2 text-slate-400 material-symbols-outlined text-base">person</span>
                        <input wire:model.defer="customer_name" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border-slate-200 rounded-lg text-[11px] font-bold text-text-main focus:ring-1 focus:ring-primary focus:bg-white transition-all" placeholder="Nama Pelanggan" type="text"/>
                    </div>
                    <div class="relative w-28">
                        <span class="absolute left-2.5 top-2 text-slate-400 material-symbols-outlined text-base">table_bar</span>
                        <input wire:model.defer="table_number" class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border-slate-200 rounded-lg text-[11px] font-bold text-text-main focus:ring-1 focus:ring-primary focus:bg-white transition-all" placeholder="Meja" type="text"/>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-3 space-y-2 bg-slate-50/30">
                @if(empty($cart))
                    <div class="h-full flex flex-col items-center justify-center text-slate-300">
                        <span class="material-symbols-outlined text-6xl">shopping_basket</span>
                        <p class="mt-2 text-sm font-bold">Keranjang Kosong</p>
                    </div>
                @else
                    @foreach($cart as $id => $item)
                        <div class="flex flex-col gap-1.5 p-2.5 bg-white rounded-xl border border-border-light shadow-sm group">
                            <div class="flex justify-between items-start gap-2">
                                <div class="flex gap-2">
                                    <div class="size-10 rounded-lg bg-cover bg-center shrink-0 border border-slate-100" style="background-image: url('{{ $item['image'] ?: 'https://via.placeholder.com/100x100?text=Item' }}');"></div>
                                    <div class="overflow-hidden">
                                        <h4 class="font-bold text-text-main text-[13px] truncate">{{ $item['name'] }}</h4>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[11px] font-bold text-primary">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                            @if($item['note'])
                                                <span class="text-[10px] text-orange-600 font-medium italic truncate max-w-[100px]">"{{ $item['note'] }}"</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <span class="font-bold text-text-main text-xs shrink-0 pt-1">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-1.5 border-t border-slate-50">
                                <button wire:click="openNote({{ $id }})" class="text-[10px] text-primary font-bold hover:text-primary-dark flex items-center gap-1 transition-colors">
                                    <span class="material-symbols-outlined text-[14px]">edit_note</span> 
                                    {{ $item['note'] ? 'Ubah Catatan' : 'Tambah Catatan' }}
                                </button>
                                <div class="flex items-center bg-slate-50 rounded-lg border border-slate-200 h-7 overflow-hidden">
                                    <button wire:click="removeFromCart({{ $id }})" class="w-7 h-full flex items-center justify-center text-text-secondary hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-xs">remove</span>
                                    </button>
                                    <span class="w-7 text-center text-xs font-bold text-text-main">{{ $item['quantity'] }}</span>
                                    <button wire:click="addToCart({{ $id }})" class="w-7 h-full flex items-center justify-center text-text-secondary hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-xs">add</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="px-5 py-4 bg-surface-white border-t border-border-light shadow-lg z-20 shrink-0">
                <div class="space-y-1.5 mb-4 bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <div class="flex justify-between text-[11px] text-text-secondary font-medium">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[11px] text-text-secondary font-medium">
                        <span>Pajak (10%)</span>
                        <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="my-1 border-t border-dashed border-slate-300"></div>
                    <div class="flex justify-between items-end">
                        <span class="text-xs font-black text-text-main">TOTAL BAYAR</span>
                        <span class="text-lg font-black text-primary tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mb-4">
                    @foreach(['Tunai', 'Kartu', 'QRIS'] as $method)
                        <button wire:click="selectPayment('{{ $method }}')" class="flex flex-col items-center justify-center gap-1 h-12 rounded-xl border-2 transition-all {{ $payment_method === $method ? 'border-primary bg-primary-light text-primary' : 'border-slate-100 bg-white text-slate-400 hover:border-primary/30' }}">
                            <span class="material-symbols-outlined text-xl">{{ $method === 'Tunai' ? 'payments' : ($method === 'Kartu' ? 'credit_card' : 'qr_code_scanner') }}</span>
                            <span class="text-[9px] font-black uppercase tracking-widest">{{ $method }}</span>
                        </button>
                    @endforeach
                </div>

                <button wire:click="checkout" wire:loading.attr="disabled" wire:target="checkout" class="w-full h-12 bg-primary hover:bg-primary-dark text-white rounded-xl font-bold text-sm shadow-lg shadow-primary/20 flex items-center justify-center gap-1 transition-all active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed">
                    <div wire:loading.remove wire:target="checkout" class="flex items-center gap-1">
                        <span>Proses Checkout ({{ $payment_method }})</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </div>
                    <div wire:loading.flex wire:target="checkout" class="hidden items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memproses...</span>
                    </div>
                </button>
            </div>
        </aside>
    </main>

    <!-- Note Modal -->
    @if($activeNoteId)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-fade-in">
            <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl animate-scale-up">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-bold text-text-main">Catatan Pesanan</h3>
                    <button wire:click="$set('activeNoteId', null)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined">close</span></button>
                </div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">{{ $cart[$activeNoteId]['name'] }}</p>
                <textarea wire:model.defer="noteText" rows="3" class="w-full rounded-xl border-slate-200 focus:border-primary focus:ring-primary text-sm p-3 mb-6" placeholder="Contoh: Kurangi gula, es dipisah..."></textarea>
                <div class="flex gap-3">
                    <button wire:click="$set('activeNoteId', null)" class="flex-1 py-3 text-sm font-bold text-slate-400 hover:bg-slate-50 rounded-xl transition-colors">Batal</button>
                    <button wire:click="saveNote" class="flex-1 py-3 bg-primary text-white text-sm font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary-dark transition-all">Simpan</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Logout Confirmation Modal (POS) -->
    <div 
        x-show="showLogoutModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="showLogoutModal = false"
        @keydown.escape.window="showLogoutModal = false"
        class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center overflow-hidden relative">
            <div class="size-16 rounded-full bg-red-100 text-red-500 mx-auto flex items-center justify-center mb-4 text-3xl">
                <span class="material-symbols-outlined text-[32px]">logout</span>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Ingin Keluar?</h3>
            <p class="text-sm text-slate-500 mb-6">Sesi kasir akan diakhiri. Pastikan tidak ada transaksi yang menggantung.</p>
            <div class="grid grid-cols-2 gap-3">
                <button @click="showLogoutModal = false" class="py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                <a href="/logout" class="py-2.5 rounded-xl bg-red-500 text-white font-bold text-sm hover:bg-red-600 transition-colors flex items-center justify-center">Ya, Keluar</a>
            </div>
        </div>
    </div>
</div>
