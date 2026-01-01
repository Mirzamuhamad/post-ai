<div class="flex h-full flex-col overflow-hidden">
    <!-- Header -->
    <header class="h-16 flex items-center justify-between px-8 bg-white border-b border-border-color shrink-0 shadow-sm z-10">
        <div class="flex items-center gap-4">
            <h2 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-blue-600">Ringkasan Toko</h2>
        </div>
            <div class="flex items-center gap-4">
                <div class="text-sm text-right hidden md:block">
                    <p class="font-bold text-text-primary">{{ now()->format('l, d F Y') }}</p>
                    <p class="text-xs text-text-secondary">Toko Beroperasi Normal</p>
                </div>
                <button class="relative p-2 rounded-lg text-text-secondary hover:bg-gray-100 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full border border-white"></span>
                </button>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 md:p-8">
            <div class="max-w-[1400px] mx-auto flex flex-col gap-8">
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 p-5 shadow-lg text-white">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <span class="material-symbols-outlined">payments</span>
                            </div>
                        </div>
                        <p class="text-blue-100 text-sm font-medium">Total Pendapatan</p>
                        <p class="text-2xl font-bold mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-orange-50 rounded-lg text-orange-600">
                                <span class="material-symbols-outlined">shopping_bag</span>
                            </div>
                        </div>
                        <p class="text-text-secondary text-sm font-medium">Total Transaksi</p>
                        <p class="text-2xl font-bold text-text-primary mt-1">{{ $totalTransactions }}</p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-purple-50 rounded-lg text-purple-600">
                                <span class="material-symbols-outlined">inventory_2</span>
                            </div>
                        </div>
                        <p class="text-text-secondary text-sm font-medium">Total Produk</p>
                        <p class="text-2xl font-bold text-text-primary mt-1">{{ number_format($totalProducts) }}</p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
                        <div class="flex justify-between items-start mb-4">
                            <div class="p-2 bg-red-50 rounded-lg text-red-600">
                                <span class="material-symbols-outlined">warning</span>
                            </div>
                            <a href="/products" class="text-xs font-medium text-blue-600 hover:underline">Lihat Detail</a>
                        </div>
                        <p class="text-text-secondary text-sm font-medium">Stok Rendah</p>
                        <p class="text-2xl font-bold text-text-primary mt-1">{{ $lowStockItems }} Item</p>
                    </div>
                </div>
                

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Recent Transactions -->
                    <div class="lg:col-span-2 flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-text-primary">Transaksi Terbaru</h3>
                            <a href="/transaction-history" class="text-sm font-medium text-primary hover:text-blue-700 flex items-center gap-1">
                                Lihat Semua <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                        <div class="border border-border-color rounded-xl overflow-hidden bg-white shadow-sm">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-gray-50 border-b border-border-color">
                                        <tr>
                                            <th class="py-3 px-4 text-xs font-bold uppercase text-text-secondary">ID</th>
                                            <th class="py-3 px-4 text-xs font-bold uppercase text-text-secondary">Waktu</th>
                                            <th class="py-3 px-4 text-xs font-bold uppercase text-text-secondary">Total</th>
                                            <th class="py-3 px-4 text-xs font-bold uppercase text-text-secondary text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse($recentTransactions as $trx)
                                        <tr class="hover:bg-blue-50 transition-colors">
                                            <td class="py-3 px-4 text-sm font-medium text-primary">#{{ $trx->invoice_no }}</td>
                                            <td class="py-3 px-4 text-sm text-text-secondary">{{ $trx->created_at->format('H:i') }}</td>
                                            <td class="py-3 px-4 text-sm font-bold text-text-primary">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                            <td class="py-3 px-4 text-right">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $trx->status == 'Selesai' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-orange-50 text-orange-700 border border-orange-200' }}">{{ $trx->status }}</span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="py-10 text-center text-text-muted text-sm">Belum ada transaksi hari ini.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Sales Chart Section inside the same column -->
                        <div class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm mt-4">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-sm font-bold text-text-primary uppercase tracking-wider">Tren Penjualan (7 Hari)</h3>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="size-2 rounded-full bg-primary"></span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pendapatan</span>
                                </div>
                            </div>
                            <div class="h-[250px] w-full relative">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top Products -->
                    <div class="flex flex-col gap-4">
                        <h3 class="text-lg font-bold text-text-primary">Produk Terlaris</h3>
                        <div class="border border-border-color rounded-xl bg-white shadow-sm p-4 flex flex-col gap-4">
                            @forelse($topProducts as $product)
                            <div class="flex items-center gap-3 pb-3 border-b border-gray-50 last:border-0 last:pb-0">
                                <div class="size-10 rounded bg-slate-100 bg-cover bg-center" style='background-image: url("{{ optional($product->product)->image }}");'></div>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-text-primary">{{ $product->name }}</p>
                                    <p class="text-xs text-text-secondary">{{ $product->total_sold }} terjual</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-center text-text-muted text-xs py-4">Belum ada data penjualan.</p>
                            @endforelse
                            <a href="/products" class="w-full text-center text-xs font-medium text-primary hover:text-blue-700 mt-2">Lihat Semua Produk</a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Generate labels and data from PHP
            // Use fallback empty array if data is null
            const salesData = @json($dailySales ?? []);
            
            const labels = salesData.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            });
            
            const dataValues = salesData.map(item => item.revenue);

            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: dataValues,
                        borderColor: '#3b82f6',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#3b82f6',
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#3b82f6',
                        pointHoverBorderColor: '#fff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(226, 232, 240, 0.5)',
                                drawBorder: false
                            },
                            ticks: {
                                font: { size: 11 },
                                color: '#64748b',
                                callback: function(value) {
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                                    if (value >= 1000) return (value / 1000) + 'K';
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 11 },
                                color: '#64748b'
                            }
                        }
                    }
                }
            });
        });
    </script>
</div>
