<div class="flex flex-col h-screen" wire:poll.10s>
    <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-[#e7ebf3] dark:border-gray-800 bg-white dark:bg-[#1a202c] px-6 py-3 shrink-0 z-20 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-center size-10 rounded-lg bg-primary/10 text-primary">
                <span class="material-symbols-outlined text-[28px]">skillet</span>
            </div>
            <div>
                <h2 class="text-[#0d121b] dark:text-white text-lg font-bold leading-tight">Dapur Utama</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Station 1 • Lantai 1</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="hidden md:flex flex-col items-end mr-4">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Waktu Sekarang</span>
                <span class="text-xl font-bold font-display" id="clock">--:--:--</span>
            </div>
            <div class="flex gap-3">
                <button class="flex items-center gap-2 px-4 h-10 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 font-bold text-sm">
                    <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Online
                </button>
                <a href="{{ route('dashboard') }}" class="flex size-10 items-center justify-center rounded-lg bg-[#e7ebf3] dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <span class="material-symbols-outlined text-gray-700 dark:text-white">dashboard</span>
                </a>
                <div class="bg-center bg-no-repeat bg-cover rounded-full size-10 border-2 border-white dark:border-gray-700 shadow-sm cursor-pointer" style='background-image: url("{{ auth()->user()->image ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}");'>
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">
        <main class="flex-1 flex flex-col min-w-0 bg-background-light dark:bg-background-dark relative">
            <div class="px-6 py-4 flex flex-col md:flex-row gap-4 items-start md:items-center justify-between shrink-0">
                <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                    <button wire:click="setFilter('semua')" class="flex h-10 px-5 items-center justify-center gap-2 rounded-full {{ $filterStatus == 'semua' ? 'bg-primary text-white shadow-md' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700' }} transition-transform active:scale-95">
                        <span class="font-bold text-sm">Semua</span>
                        <span class="{{ $filterStatus == 'semua' ? 'bg-white/20' : 'bg-gray-100 dark:bg-gray-700 text-gray-500' }} px-1.5 py-0.5 rounded text-xs">{{ $counts['semua'] }}</span>
                    </button>
                    <button wire:click="setFilter('baru')" class="flex h-10 px-5 items-center justify-center gap-2 rounded-full {{ $filterStatus == 'baru' ? 'bg-primary text-white shadow-md' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700' }} hover:border-primary/50 transition-colors">
                        <span class="font-medium text-sm {{ $filterStatus == 'baru' ? 'text-white' : 'text-gray-700 dark:text-gray-200' }}">Baru</span>
                        <span class="bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 px-1.5 py-0.5 rounded text-xs font-bold">{{ $counts['baru'] }}</span>
                    </button>
                    <button wire:click="setFilter('proses')" class="flex h-10 px-5 items-center justify-center gap-2 rounded-full {{ $filterStatus == 'proses' ? 'bg-warning text-white shadow-md' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700' }} hover:border-warning/50 transition-colors">
                        <span class="font-medium text-sm {{ $filterStatus == 'proses' ? 'text-white' : 'text-gray-700 dark:text-gray-200' }}">Proses</span>
                        <span class="bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-200 px-1.5 py-0.5 rounded text-xs font-bold">{{ $counts['proses'] }}</span>
                    </button>
                    <button wire:click="setFilter('selesai')" class="flex h-10 px-5 items-center justify-center gap-2 rounded-full {{ $filterStatus == 'selesai' ? 'bg-success text-white shadow-md' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700' }} hover:border-success/50 transition-colors">
                        <span class="font-medium text-sm {{ $filterStatus == 'selesai' ? 'text-white' : 'text-gray-700 dark:text-gray-200' }}">Selesai</span>
                        <span class="bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200 px-1.5 py-0.5 rounded text-xs font-bold">{{ $counts['selesai'] }}</span>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    @if (session()->has('message'))
                        <span class="text-xs font-bold text-success animate-fade-in mr-4">{{ session('message') }}</span>
                    @endif
                    <button class="flex items-center gap-2 text-primary font-bold text-sm hover:underline">
                        <span class="material-symbols-outlined text-lg">notifications_active</span>
                        Panggil Pelayan
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6 pt-2">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @forelse($transactions as $trx)
                    @php
                        $borderColor = 'border-l-primary';
                        $bgColor = 'bg-blue-50/50';
                        $statusLabel = 'Baru Masuk';
                        $statusText = 'text-primary';

                        if($trx->kitchen_status == 'proses') {
                            $borderColor = 'border-l-warning';
                            $bgColor = 'bg-orange-50/50';
                            $statusLabel = 'Sedang Diproses';
                            $statusText = 'text-warning';
                        } elseif ($trx->kitchen_status == 'selesai') {
                            $borderColor = 'border-l-success';
                            $bgColor = 'bg-green-50/50';
                            $statusLabel = 'Selesai';
                            $statusText = 'text-success';
                        }
                        
                        // Check if delayed (> 15 mins)
                        $isDelayed = $trx->created_at->diffInMinutes(now()) > 15 && $trx->kitchen_status != 'selesai';
                        if($isDelayed) {
                            $borderColor = 'border-l-secondary';
                            $statusLabel = 'Terlambat';
                            $statusText = 'text-secondary';
                        }
                    @endphp
                    <article class="flex flex-col bg-white dark:bg-[#1a202c] rounded-xl shadow-sm border-l-4 {{ $borderColor }} overflow-hidden hover:shadow-md transition-shadow h-full {{ $isDelayed ? 'ring-2 ring-secondary/20' : '' }}">
                        <div class="p-4 {{ $bgColor }} dark:bg-opacity-10 flex justify-between items-start border-b border-gray-100 dark:border-gray-800">
                            <div>
                                <h3 class="font-black text-xl text-gray-900 dark:text-white">{{ $trx->table_number ?: 'Tanpa Meja' }}</h3>
                                <div class="flex items-center gap-1.5 mt-1 mb-1.5">
                                    <span class="material-symbols-outlined text-gray-400 text-sm">person</span>
                                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $trx->customer_name ?: 'Pelanggan' }}</span>
                                </div>
                                <span class="text-[10px] font-bold {{ $statusText }} uppercase tracking-wider flex items-center gap-1">
                                    @if($isDelayed) <span class="material-symbols-outlined text-[14px]">warning</span> @endif
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-2xl font-black {{ $isDelayed ? 'text-secondary' : ($trx->kitchen_status == 'baru' ? 'text-primary' : 'text-gray-700 dark:text-gray-300') }} font-display {{ $trx->kitchen_status == 'baru' ? 'animate-pulse' : '' }}">
                                    {{ $trx->created_at->diff(now())->format('%H:%I') }}
                                </span>
                                <span class="text-[10px] text-gray-400 font-bold">#{{ $trx->invoice_no }}</span>
                            </div>
                        </div>
                        <div class="p-4 flex-1 space-y-3">
                            @foreach($trx->details as $item)
                                @if($item->product && $item->product->category && $item->product->category->needs_kitchen)
                                <div class="flex gap-3">
                                    <span class="font-black text-lg w-6 text-center text-primary">{{ $item->quantity }}x</span>
                                    <div class="flex-1">
                                        <p class="font-bold text-md leading-tight text-gray-800 dark:text-gray-100">{{ $item->name }}</p>
                                        {{-- If note exists, display it --}}
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="p-4 mt-auto border-t border-gray-100 dark:border-gray-800">
                            @if($trx->kitchen_status == 'baru')
                                <button wire:click="startCooking({{ $trx->id }})" class="w-full bg-primary hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">skillet</span>
                                    Mulai Masak
                                </button>
                            @elseif($trx->kitchen_status == 'proses')
                                <button wire:click="markAsDone({{ $trx->id }})" class="w-full bg-success hover:bg-emerald-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-success/20 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">check_circle</span>
                                    Selesai Masak
                                </button>
                            @else
                                <div class="flex items-center justify-center py-2 text-success font-bold gap-2">
                                    <span class="material-symbols-outlined">verified</span>
                                    Pesanan Siap
                                </div>
                            @endif
                        </div>
                    </article>
                    @empty
                    <div class="col-span-full py-20 flex flex-col items-center justify-center text-gray-400">
                        <span class="material-symbols-outlined text-[64px] mb-4">restaurant</span>
                        <p class="font-medium">Belum ada pesanan aktif saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>
        
        <aside class="w-80 bg-white dark:bg-[#151b26] border-l border-[#e7ebf3] dark:border-gray-800 flex flex-col shrink-0 hidden xl:flex shadow-xl z-10">
            <div class="p-5 border-b border-[#e7ebf3] dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/20">
                <h3 class="text-lg font-bold text-[#0d121b] dark:text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">list_alt</span>
                    Ringkasan Item
                </h3>
                <p class="text-xs text-gray-500 mt-1">Total pesanan aktif untuk dimasak</p>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-2">
                @forelse($itemSummary as $item)
                <div class="flex justify-between items-center p-3 rounded-xl bg-slate-50 dark:bg-gray-800 border border-slate-100 dark:border-gray-700">
                    <span class="font-bold text-sm text-gray-700 dark:text-gray-300">{{ $item->name }}</span>
                    <span class="bg-primary/10 text-primary text-md font-black px-3 py-1 rounded-lg">x{{ $item->total_qty }}</span>
                </div>
                @empty
                <p class="text-center text-xs text-gray-400 py-10 italic">Tidak ada item aktif</p>
                @endforelse
            </div>
            <div class="p-5 border-t border-[#e7ebf3] dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/20">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-sm font-bold text-gray-500 uppercase tracking-widest">Total Tiket</span>
                    <span class="font-black text-xl text-gray-900 dark:text-white">{{ $counts['semua'] }}</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <button class="bg-white border border-slate-200 text-slate-700 text-xs font-bold py-3 rounded-xl hover:bg-slate-50 transition-all shadow-sm">HISTORY</button>
                    <button class="bg-slate-800 text-white text-xs font-bold py-3 rounded-xl hover:bg-slate-900 transition-all shadow-sm">SETTINGS</button>
                </div>
            </div>
        </aside>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const clockEl = document.getElementById('clock');
            if(clockEl) clockEl.textContent = `${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</div>
