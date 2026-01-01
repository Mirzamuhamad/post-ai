<div class="flex h-full flex-col overflow-hidden">
    <!-- Header -->
    <header class="h-16 flex items-center justify-between px-8 bg-white border-b border-border-color shrink-0 shadow-sm z-10">
        <div class="hidden md:flex flex-col">
            <h2 class="text-xl font-bold leading-tight text-text-main">Riwayat Transaksi</h2>
            <p class="text-xs text-text-muted mt-0.5">Pantau semua aktivitas penjualan</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden sm:block">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400" style="font-size: 20px;">search</span>
                <input wire:model.debounce.500ms="search" class="h-10 w-64 rounded-lg border border-slate-200 bg-slate-50 pl-10 pr-4 text-sm text-text-main placeholder-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all font-medium" placeholder="Cari No. Invoice..." type="text"/>
            </div>
            <button class="relative p-2 rounded-lg text-text-muted hover:bg-slate-50 hover:text-primary transition-all">
                <span class="material-symbols-outlined text-[20px]">notifications</span>
                <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
            </button>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 bg-background-light">
        <div class="max-w-[1400px] mx-auto space-y-6">
            @if (session()->has('message'))
                <div class="flex items-center gap-3 rounded-xl bg-emerald-50 px-4 py-3 text-emerald-700 border border-emerald-100 shadow-sm animate-fade-in">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span class="text-sm font-bold">{{ session('message') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="flex items-center gap-3 rounded-xl bg-red-50 px-4 py-3 text-red-700 border border-red-100 shadow-sm animate-fade-in">
                    <span class="material-symbols-outlined">error</span>
                    <span class="text-sm font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Filter Bar -->
            <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:flex-row md:items-center md:justify-between transition-all hover:shadow-md">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative min-w-[160px]">
                        <select wire:model="status" class="h-11 w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 px-4 pr-10 text-sm font-semibold text-text-main focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer">
                            <option>Semua Status</option>
                            <option>Selesai</option>
                            <option>Menunggu</option>
                            <option>Dibatalkan</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-slate-400">expand_more</span>
                    </div>
                    
                    <div class="relative min-w-[170px]">
                        <select wire:model="payment_method" class="h-11 w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 px-4 pr-10 text-sm font-semibold text-text-main focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer">
                            <option>Semua Metode</option>
                            <option>Tunai</option>
                            <option>Kartu Kredit</option>
                            <option>QRIS</option>
                            <option>Transfer Bank</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-slate-400">expand_more</span>
                    </div>

                    <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1">
                        <div class="flex flex-col">
                            <label class="text-[10px] font-bold text-slate-400 uppercase ml-1">Dari</label>
                            <input type="date" wire:model="date_from" class="h-8 border-none bg-transparent text-sm font-semibold text-slate-700 focus:ring-0 p-0">
                        </div>
                        <div class="w-px h-6 bg-slate-200 mx-1"></div>
                        <div class="flex flex-col">
                            <label class="text-[10px] font-bold text-slate-400 uppercase ml-1">Hingga</label>
                            <input type="date" wire:model="date_to" class="h-8 border-none bg-transparent text-sm font-semibold text-slate-700 focus:ring-0 p-0">
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <button wire:click="exportExcel" class="flex h-11 items-center gap-2 rounded-xl bg-emerald-50 px-6 text-sm font-bold text-emerald-600 hover:bg-emerald-600 hover:text-white border border-emerald-100 transition-all">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        <span>Ekspor Excel</span>
                    </button>
                </div>
            </div>

            <!-- Table Card -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white shadow-sm transition-all hover:shadow-md">
                <div class="overflow-x-auto overflow-y-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Invoice</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Waktu Transaksi</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Kasir</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Metode</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-right text-slate-400">Total Tagihan</th>
                                <th class="py-4 px-6 text-[11px] font-bold uppercase tracking-wider text-center text-slate-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($transactions as $trx)
                            <tr class="hover:bg-blue-50/40 transition-colors group">
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg bg-blue-50 text-primary font-bold text-xs ring-1 ring-inset ring-blue-700/10">
                                        #{{ $trx->invoice_no }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-slate-700">{{ $trx->created_at->format('d M Y') }}</span>
                                        <span class="text-xs text-slate-400">{{ $trx->created_at->format('H:i') }} WIB</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2.5">
                                        <div class="size-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600 uppercase">
                                            {{ substr($trx->user->name ?? '?', 0, 2) }}
                                        </div>
                                        <span class="text-sm font-medium text-slate-700">{{ $trx->user->name ?? 'Kasir Default' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-slate-400 text-[18px]">payments</span>
                                        <span class="text-sm font-medium text-slate-600">{{ $trx->payment_method }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $statusClasses = [
                                            'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-600/10',
                                            'Menunggu' => 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-600/10',
                                            'Dibatalkan' => 'bg-red-50 text-red-700 border-red-200 ring-red-600/10',
                                        ];
                                        $dotClasses = [
                                            'Selesai' => 'bg-emerald-500',
                                            'Menunggu' => 'bg-amber-500',
                                            'Dibatalkan' => 'bg-red-500',
                                        ];
                                        $currentClass = $statusClasses[$trx->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                                        $currentDot = $dotClasses[$trx->status] ?? 'bg-slate-500';
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $currentClass }}">
                                        <span class="size-1.5 rounded-full {{ $currentDot }}"></span>
                                        {{ $trx->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <span class="text-sm font-bold text-slate-700 tabular-nums">Rp {{ number_format($trx->total, 0, ',', '.') }}</span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="/transaction-summary?id={{ $trx->id }}" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-primary/10 hover:text-primary transition-all" title="Detail">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                        <a href="/transaction-summary?id={{ $trx->id }}&autoprint=true" target="_blank" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 transition-all" title="Cetak Struk">
                                            <span class="material-symbols-outlined text-[20px]">print</span>
                                        </a>
                                        @if($trx->status !== 'Dibatalkan')
                                        <button wire:click="$set('confirmingCancellation', {{ $trx->id }})" class="flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 transition-all" title="Batalkan Transaksi">
                                            <span class="material-symbols-outlined text-[20px]">close</span>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="material-symbols-outlined text-[48px] text-slate-200">history</span>
                                        <p class="text-sm font-medium text-slate-400">Tidak ada riwayat transaksi ditemukan untuk pencarian ini.</p>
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
                                <option value="100">100 Baris</option>
                            </select>
                            <p class="text-xs text-slate-400 font-medium whitespace-nowrap">
                                Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi
                            </p>
                        </div>
                        <div class="font-medium">
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    @if($confirmingCancellation)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fade-in">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden animate-scale-up">
            <div class="p-8 text-center">
                <div class="size-20 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-6 ring-8 ring-red-50/50">
                    <span class="material-symbols-outlined text-4xl">warning</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">Konfirmasi Pembatalan</h3>
                <p class="text-sm text-slate-500 leading-relaxed mb-8">
                    Apakah Anda yakin ingin membatalkan transaksi <span class="font-bold text-slate-900">#{{ \App\Models\Transaction::find($confirmingCancellation)->invoice_no }}</span>? 
                    <br><br>
                    Tindakan ini akan mengembalikan stok produk dan tidak dapat dibatalkan kembali.
                </p>
                <div class="flex flex-col gap-3">
                    <button wire:click="cancelTransaction({{ $confirmingCancellation }})" class="w-full h-12 rounded-xl bg-red-600 text-white text-sm font-bold shadow-lg shadow-red-600/20 hover:bg-red-700 transition-all active:scale-[0.98]">
                        Ya, Batalkan Transaksi
                    </button>
                    <button wire:click="$set('confirmingCancellation', null)" class="w-full h-12 rounded-xl bg-slate-50 text-slate-600 text-sm font-bold hover:bg-slate-100 transition-all">
                        Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
