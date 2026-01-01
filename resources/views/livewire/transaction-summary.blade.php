<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    /* Improved Print Styles */
    @media print {
        /* Hide everything that has the 'no-print' class */
        .no-print {
            display: none !important;
        }

        /* Ensure the printable receipt is shown */
        #printable-receipt {
            display: block !important;
            visibility: visible !important;
            width: 100% !important;
            max-width: 80mm !important;
            margin: 0 auto !important;
            padding: 0 !important;
            background: white !important;
            color: black !important;
        }

        /* Generic cleanup */
        aside, header, nav, button, a {
            display: none !important;
        }

        body, html {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        @page {
            margin: 0;
            size: auto;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('autoprint')) {
            window.print();
        }
    });
</script>

<div class="flex h-full flex-col overflow-hidden">
    @if($transaction)
    <div class="flex-1 overflow-y-auto px-4 py-8 md:px-8 lg:px-20 bg-background-light no-print">
        <div class="max-w-[1200px] mx-auto flex flex-col gap-6">
            <div class="flex flex-col items-center justify-center py-6 text-center animate-fade-in">
                <div class="size-16 rounded-full bg-green-500/10 flex items-center justify-center mb-4 ring-1 ring-green-500/20">
                    <span class="material-symbols-outlined text-green-600 text-4xl">check_circle</span>
                </div>
                <h1 class="text-slate-900 dark:text-white tracking-tight text-3xl font-bold leading-tight">Pembayaran Berhasil</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2">Tanda terima telah dicatat dalam sistem.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Receipt Details -->
                <div class="lg:col-span-2 flex flex-col gap-6">
                    <div class="rounded-xl border border-slate-200 dark:border-[#324467] bg-white dark:bg-[#192233] overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-slate-200 dark:border-[#324467] flex justify-between items-center bg-blue-50/50 dark:bg-[#1f2b3e]">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Item Dibeli</h3>
                            <span class="text-xs font-medium px-2 py-1 rounded bg-white border border-blue-100 dark:bg-[#324467] dark:border-none text-primary dark:text-slate-300">{{ $transaction->details->count() }} Item</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-blue-50/30 dark:bg-[#1f2b3e]/50 border-b border-slate-200 dark:border-[#324467]">
                                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Detail Item</th>
                                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-24 text-center">Jml</th>
                                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-32 text-right">Harga</th>
                                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-32 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-[#324467]">
                                    @foreach($transaction->details as $detail)
                                    <tr class="group hover:bg-blue-50/50 dark:hover:bg-[#232f48] transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 rounded bg-slate-100 dark:bg-[#324467] bg-center bg-cover flex-shrink-0" style='background-image: url("{{ $detail->product->image ?? '' }}");'></div>
                                                <div>
                                                    <p class="text-sm font-medium text-slate-900 dark:text-white">{{ $detail->name }}</p>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $detail->product->category->name ?? 'Produk' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center text-sm text-slate-600 dark:text-slate-300">{{ $detail->quantity }}</td>
                                        <td class="px-6 py-4 text-right text-sm text-slate-600 dark:text-slate-300">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-right text-sm font-medium text-slate-900 dark:text-white">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="bg-blue-50/30 dark:bg-[#1f2b3e] px-6 py-6 border-t border-slate-200 dark:border-[#324467]">
                            <div class="flex flex-col gap-3 max-w-xs ml-auto">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500 dark:text-slate-400">Subtotal</span>
                                    <span class="text-slate-900 dark:text-white font-medium">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500 dark:text-slate-400">Pajak (10%)</span>
                                    <span class="text-slate-900 dark:text-white font-medium">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
                                </div>
                                <div class="h-px bg-slate-200 dark:bg-[#324467] my-1"></div>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-lg font-bold text-slate-900 dark:text-white">Total Akhir</span>
                                    <span class="text-2xl font-black text-primary dark:text-blue-400">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Info -->
                <div class="flex flex-col gap-6">
                    <div class="rounded-xl border border-slate-200 dark:border-[#324467] bg-white dark:bg-[#192233] p-6 shadow-sm overflow-hidden relative">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-full -translate-y-12 translate-x-12"></div>
                        <h4 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-6 relative">Detail Transaksi</h4>
                        
                        <div class="space-y-6 relative">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-slate-500 dark:text-slate-400">No. Invoice</span>
                                <span class="text-base font-bold text-slate-900 dark:text-white tracking-tight">{{ $transaction->invoice_no }}</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Tanggal Transaksi</span>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $transaction->created_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Metode Pembayaran</span>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-[20px]">payments</span>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $transaction->payment_method }}</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-slate-500 dark:text-slate-400">Nama Kasir</span>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $transaction->user->name ?? 'Kasir Default' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button onclick="window.print()" class="w-full py-4 rounded-xl bg-primary hover:bg-blue-700 text-white font-bold flex items-center justify-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-[0.98]">
                            <span class="material-symbols-outlined">print</span>
                            Cetak Struk
                        </button>
                        <a href="/" class="w-full py-4 rounded-xl border-2 border-slate-200 dark:border-[#324467] text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-[#1f2b3e] font-bold flex items-center justify-center gap-2 transition-all">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            Kembali ke POS
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Receipt (Visible only during print) -->
    <div id="printable-receipt" style="display: none;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 18px; color: black !important; font-family: sans-serif;">SwiftPOS Station</h2>
            <p style="margin: 5px 0; font-size: 12px; color: black !important; font-family: sans-serif;">Jl. Raya Teknologi No. 42, Jakarta</p>
            <p style="margin: 0; font-size: 12px; color: black !important; font-family: sans-serif;">Telp: (021) 555-0123</p>
        </div>

        <div style="border-top: 1px dashed black; padding: 10px 0;">
            <table style="width: 100%; font-size: 12px; color: black !important; font-family: sans-serif;">
                <tr>
                    <td style="color: black !important;">No. Inv</td>
                    <td style="color: black !important;">: {{ $transaction->invoice_no }}</td>
                </tr>
                <tr>
                    <td style="color: black !important;">Tanggal</td>
                    <td style="color: black !important;">: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="color: black !important;">Kasir</td>
                    <td style="color: black !important;">: {{ $transaction->user->name ?? 'Kasir' }}</td>
                </tr>
            </table>
        </div>

        <div style="border-top: 1px dashed black; border-bottom: 1px dashed black; padding: 10px 0; margin-bottom: 10px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 12px; color: black !important; font-family: sans-serif;">
                @foreach($transaction->details as $detail)
                <tr>
                    <td colspan="3" style="padding-top: 5px; color: black !important;">{{ $detail->name }}</td>
                </tr>
                <tr>
                    <td style="width: 20%; color: black !important;">{{ $detail->quantity }} x</td>
                    <td style="width: 40%; color: black !important;">{{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td style="width: 40%; text-align: right; color: black !important;">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </table>
        </div>

        <div style="padding-bottom: 15px;">
            <table style="width: 100%; font-size: 12px; color: black !important; font-family: sans-serif;">
                <tr>
                    <td style="width: 60%; text-align: right; border-top: 1px dashed #ccc; padding-top: 5px; color: black !important;">Subtotal:</td>
                    <td style="width: 40%; text-align: right; border-top: 1px dashed #ccc; padding-top: 5px; color: black !important;">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="width: 60%; text-align: right; color: black !important;">Pajak (10%):</td>
                    <td style="width: 40%; text-align: right; color: black !important;">Rp {{ number_format($transaction->tax, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold; font-size: 14px;">
                    <td style="width: 60%; text-align: right; padding-top: 5px; color: black !important;">TOTAL:</td>
                    <td style="width: 40%; text-align: right; padding-top: 5px; color: black !important;">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div style="border-top: 1px dashed black; padding: 10px 0; text-align: center;">
            <p style="margin: 0; color: black !important; font-family: sans-serif;">Pembayaran: {{ $transaction->payment_method }}</p>
            <div style="margin-top: 20px;">
                <p style="margin: 0; font-weight: bold; color: black !important; font-family: sans-serif;">TERIMA KASIH</p>
                <p style="margin: 5px 0; color: black !important; font-family: sans-serif;">Selamat Menikmati!</p>
            </div>
        </div>

        <div style="text-align: center; font-size: 10px; margin-top: 10px; color: #555 !important; font-family: sans-serif;">
            <p>--- Powered by SwiftPOS ---</p>
        </div>
    </div>
    @else
    <div class="flex-1 flex flex-col items-center justify-center text-center p-8">
        <span class="material-symbols-outlined text-6xl text-slate-300 mb-4 tracking-tighter">receipt_long</span>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">Transaksi Tidak Ditemukan</h2>
        <p class="text-slate-500 mb-6">ID transaksi yang Anda cari tidak valid atau telah dihapus.</p>
        <a href="/" class="px-6 py-3 rounded-lg bg-primary text-white font-bold shadow-lg">Kembali ke POS</a>
    </div>
    @endif
</div>
