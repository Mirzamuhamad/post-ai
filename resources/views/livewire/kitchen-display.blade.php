<div class="flex flex-col h-screen" wire:poll.10s x-data="{ showLogoutModal: false, showHistoryModal: false, showSettingsModal: false, soundEnabled: true }">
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
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="flex size-10 items-center justify-center rounded-lg bg-[#e7ebf3] dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <span class="material-symbols-outlined text-gray-700 dark:text-white">dashboard</span>
                </a>
                @endif
                <div @click="showLogoutModal = true" class="bg-center bg-no-repeat bg-cover rounded-full size-10 border-2 border-white dark:border-gray-700 shadow-sm cursor-pointer hover:ring-2 hover:ring-primary/50 transition-all" style='background-image: url("{{ auth()->user()->image ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}");'>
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
                    <button @click="showHistoryModal = true" class="bg-white border border-slate-200 text-slate-700 text-xs font-bold py-3 rounded-xl hover:bg-slate-50 transition-all shadow-sm">HISTORY</button>
                    <button @click="showSettingsModal = true" class="bg-slate-800 text-white text-xs font-bold py-3 rounded-xl hover:bg-slate-900 transition-all shadow-sm">SETTINGS</button>
                </div>
            </div>
        </aside>
    </div>

    <!-- Logout Confirmation Modal -->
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
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center overflow-hidden relative">
            <div class="size-16 rounded-full bg-red-100 text-red-500 mx-auto flex items-center justify-center mb-4 text-3xl">
                <span class="material-symbols-outlined text-[32px]">logout</span>
            </div>
            <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">Ingin Keluar?</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Sesi Anda akan diakhiri. Anda bisa masuk kembali kapan saja.</p>
            <div class="grid grid-cols-2 gap-3">
                <button @click="showLogoutModal = false" class="py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">Batal</button>
                <a href="/logout" class="py-2.5 rounded-xl bg-red-500 text-white font-bold text-sm hover:bg-red-600 transition-colors flex items-center justify-center">Ya, Keluar</a>
            </div>
        </div>
    </div>

    <!-- History Modal (Today's Completed) -->
    <div 
        x-show="showHistoryModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="showHistoryModal = false"
        @keydown.escape.window="showHistoryModal = false"
        class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-lg w-full max-h-[80vh] flex flex-col relative">
            <div class="p-6 border-b border-slate-100 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">history</span>
                    Riwayat Hari Ini (10 Terakhir)
                </h3>
                <button @click="showHistoryModal = false" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="flex-1 overflow-y-auto p-0 no-scrollbar">
                @forelse($history as $h)
                <div class="p-4 border-b border-slate-50 last:border-0 hover:bg-slate-50/50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">#{{ $h->invoice_no }}</span>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="font-bold text-slate-800 dark:text-white">{{ $h->table_number ?: 'Tanpa Meja' }}</span>
                                <span class="text-xs bg-green-100 text-green-700 font-bold px-2 py-0.5 rounded-full">Selesai</span>
                            </div>
                        </div>
                        <span class="text-xs font-mono text-slate-500" title="Lama Masak">Lama Masak : {{ $h->created_at->diff($h->updated_at)->format('%H:%I') }}</span>
                    </div>
                    <div class="text-xs text-slate-600 dark:text-slate-300">
                        @foreach($h->details as $d)
                        
                            @if($d->product && $d->product->category && $d->product->category->needs_kitchen)
                                <div>- {{ $d->quantity }}x {{ $d->name }}</div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-slate-400">
                    <p class="italic">Belum ada pesanan yang selesai</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Settings Modal (Placeholder) -->
    <div 
        x-show="showSettingsModal" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="showSettingsModal = false"
        @keydown.escape.window="showSettingsModal = false"
        class="fixed inset-0 z-[110] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-sm"
        style="display: none;"
    >
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-sm w-full p-6 relative">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Pengaturan Dapur</h3>
                <button @click="showSettingsModal = false" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl" @click="soundEnabled = !soundEnabled">
                    <div class="flex items-center gap-3">
                        <div :class="soundEnabled ? 'bg-primary text-white' : 'bg-slate-200 text-slate-500'" class="size-10 rounded-lg flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined" x-text="soundEnabled ? 'volume_up' : 'volume_off'">volume_up</span>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-slate-800">Suara Notifikasi</p>
                            <p class="text-[10px] text-slate-500">Bunyi saat pesanan baru</p>
                        </div>
                    </div>
                    <div class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors" :class="soundEnabled ? 'bg-primary' : 'bg-slate-300'">
                        <span class="inline-block size-4 transform rounded-full bg-white transition-transform duration-200 ml-1" :class="soundEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                    </div>
                </div>

                <!-- Add more settings here -->
                <div class="p-3 bg-slate-50 rounded-xl opacity-50 cursor-not-allowed">
                    <div class="flex items-center gap-3">
                        <div class="bg-slate-200 text-slate-500 size-10 rounded-lg flex items-center justify-center">
                            <span class="material-symbols-outlined">dark_mode</span>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-slate-800">Tema Gelap</p>
                            <p class="text-[10px] text-slate-500">Segera hadir</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <p class="text-[10px] text-slate-400">Versi Aplikasi 1.0.0</p>
            </div>
        </div>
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
