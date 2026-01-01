<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'Sistem POS - Admin' }}</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#3b82f6",
                        "primary-dark": "#2563eb",
                        "primary-hover": "#1D4ED8",
                        "primary-light": "#EFF6FF",
                        "primary-border": "#BFDBFE",
                        "background-light": "#f8fafc",
                        "surface": "#ffffff",
                        "text-main": "#0f172a",
                        "text-secondary": "#64748B",
                        "text-muted": "#64748b",
                        "border-color": "#e2e8f0",
                        "secondary": "#f1f5f9"
                    },
                    fontFamily: {
                        "display": ["Inter", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.375rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-display bg-background-light text-text-main antialiased overflow-hidden">
    <div x-data="{ sidebarCollapsed: false }" class="flex h-screen w-full">
        <!-- Sidebar Dinamis -->
        @if(!(request()->is('transaction-summary') && auth()->user()->role !== 'admin'))
        <aside 
            :class="sidebarCollapsed ? 'w-20' : 'w-64'"
            class="hidden flex-col border-r border-border-color bg-surface md:flex shadow-sm z-10 transition-all duration-300">
            
            <!-- Logo Section with Toggle -->
            <div 
                @click="sidebarCollapsed = !sidebarCollapsed"
                class="flex h-16 items-center gap-3 px-6 border-b border-border-color cursor-pointer hover:bg-slate-50 transition-colors group">
                <div class="flex items-center justify-center rounded-lg bg-primary p-2 shadow-sm group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-white" style="font-size: 20px;">point_of_sale</span>
                </div>
                <h1 x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="text-lg font-bold tracking-tight text-primary-dark truncate">SwiftPOS</h1>
            </div>
            
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1 scrollbar-hide">
                @if(auth()->user()->role === 'admin')
                <a href="/dashboard" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('dashboard') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('dashboard') ? 'fill-1' : '' }}">dashboard</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Dasbor</span>
                </a>
                @endif
                
                <a href="/" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('/') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('/') ? 'fill-1' : '' }}">shopping_cart</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Penjualan (POS)</span>
                </a>

                <a href="/kitchen" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('kitchen') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('kitchen') ? 'fill-1' : '' }}">skillet</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Dapur (KDS)</span>
                </a>
                
                @if(auth()->user()->role === 'admin')
                <a href="/products" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('products') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('products') ? 'fill-1' : '' }}">inventory_2</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Inventaris</span>
                </a>

                <a href="/categories" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('categories') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('categories') ? 'fill-1' : '' }}">category</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Master Kategori</span>
                </a>

                <a href="/users" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('users') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('users') ? 'fill-1' : '' }}">badge</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Manajemen Pegawai</span>
                </a>
                @endif

                <a href="/transaction-summary" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('transaction-summary') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('transaction-summary') ? 'fill-1' : '' }}">summarize</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Ringkasan</span>
                </a>
                
                @if(auth()->user()->role === 'admin')
                <a href="/transaction-history" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all {{ request()->is('transaction-history') ? 'bg-primary text-white shadow-md shadow-blue-500/20' : 'text-text-muted hover:bg-secondary hover:text-primary' }}"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined {{ request()->is('transaction-history') ? 'fill-1' : '' }}">history</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Riwayat</span>
                </a>
                @endif
            </nav>

            <div class="border-t border-border-color p-4 bg-slate-50/50">
                <a href="/logout" 
                   class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50 hover:text-red-600 transition-all"
                   :class="sidebarCollapsed ? 'justify-center gap-0' : 'gap-3'">
                    <span class="material-symbols-outlined">logout</span>
                    <span x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="truncate">Keluar</span>
                </a>
                
                <div class="mt-4 flex items-center rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden transition-all"
                     :class="sidebarCollapsed ? 'p-1' : 'p-3 gap-3'">
                    <div class="h-10 w-10 overflow-hidden rounded-full bg-slate-100 bg-center bg-cover ring-2 ring-white shrink-0" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB0JI6Lu5IjysxJRQ5K3LjUat8RC10ik5Eby6t-pvlqI_7c0_7OI_FawGQgaJG9sgA-TIADdGf7xHs0MqUEJyHGxm_MwO_eNcYJAKM6d6Wjur7kgm2TZtOoSMc4dgw635hui8fhg_5KvOpjK7yIH3-JFI2lQGVQu0aayPqs6b_uSsyxBh-rcHAZ2HtJVMeLhQ_Mxwrw2XEEqe8p_osJXqLJ2s2JiaNZzFP7G41tOpbtZe2gBedumievzzTIekSH4sUiZZCAol1kqDVy");'></div>
                    <div x-show="!sidebarCollapsed" x-transition.opacity.duration.300ms class="flex flex-1 flex-col overflow-hidden">
                        <span class="text-sm font-semibold text-text-main truncate">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                        <span class="text-[11px] text-primary font-medium tracking-wide uppercase">Aktif</span>
                    </div>
                </div>
            </div>
        </aside>
        @endif

        <!-- Main Content Slot -->
        <main class="flex h-full flex-1 flex-col overflow-hidden bg-background-light">
            {{ $slot }}
        </main>
    </div>
    @livewireScripts
</body>
</html>
