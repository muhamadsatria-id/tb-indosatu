<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Bangunan 39')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])
    @stack('head')
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        body.modal-open { overflow: hidden; }

        #desktopSidebar {
            transition:
                width 220ms ease,
                min-width 220ms ease,
                opacity 180ms ease,
                transform 220ms ease,
                border-color 180ms ease;
        }

        #desktopSidebar.desktop-sidebar-collapsed {
            width: 0 !important;
            min-width: 0 !important;
            opacity: 0;
            transform: translateX(-100%);
            border-color: transparent;
            overflow: hidden;
            pointer-events: none;
        }

        #desktopSidebarToggle {
            transition:
                background-color 180ms ease,
                color 180ms ease,
                transform 180ms ease;
        }

        #desktopSidebarToggle:active {
            transform: scale(0.94);
        }

        @media (max-width: 767px) {
            #desktopSidebar {
                display: none !important;
            }
        }

        .zenith-card {
            background: #ffffff;
            border: 1px solid #e2e6dc;
            box-shadow: 0 1px 2px rgba(27, 40, 20, 0.06), 0 8px 20px rgba(27, 40, 20, 0.04);
            border-radius: 16px;
        }

        #desktopSidebar > div:first-child {
            height: 64px;
            margin-bottom: 0;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--color-outline-variant);
        }

        #desktopSidebar nav,
        #mobileSidebar nav { padding: 16px 12px; gap: 4px; }

        #desktopSidebar nav a,
        #mobileSidebar nav a { border-radius: 6px; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-hidden h-screen flex">
    <div id="spa-progress" aria-hidden="true" class="fixed inset-x-0 top-0 z-[100] h-0.5 bg-primary opacity-0 pointer-events-none" style="width:0;transition:width 180ms ease,opacity 180ms ease;"></div>
    @php
        $activeUserName = auth()->user()->nama_lengkap ?? auth()->user()->username ?? 'Admin Kasir';
        $activeInitial = strtoupper(substr($activeUserName, 0, 1));

        $dashboardItem = [
            'label' => 'Dashboard',
            'icon' => 'dashboard',
            'url' => '/dashboard',
            'patterns' => ['dashboard'],
        ];

        $menuGroups = [
            [
                'label' => 'Master Data',
                'icon' => 'database',
                'items' => [
                    ['label' => 'Master Pelanggan', 'icon' => 'group', 'url' => '/customer', 'patterns' => ['customer*']],
                    ['label' => 'Master Barang', 'icon' => 'inventory_2', 'url' => '/product', 'patterns' => ['product*']],
                    ['label' => 'Supplier & Sales', 'icon' => 'settings_suggest', 'url' => '/master-management', 'patterns' => ['master-management*']],
                    ['label' => 'Master Harga', 'icon' => 'payments', 'url' => '/pricing', 'patterns' => ['pricing*']],
                ],
            ],
            [
                'label' => 'Transaksi',
                'icon' => 'swap_horiz',
                'items' => [
                    ['label' => 'Transaksi Penjualan', 'icon' => 'receipt_long', 'url' => '/sales', 'patterns' => ['sales*']],
                    ['label' => 'Pembelian / Restock', 'icon' => 'shopping_cart', 'url' => '/purchase', 'patterns' => ['purchase*']],
                    ['label' => 'Piutang', 'icon' => 'account_balance_wallet', 'url' => '/receivables', 'patterns' => ['receivables*']],
                    ['label' => 'Riwayat Pembayaran', 'icon' => 'history', 'url' => '/riwayat-pembayaran', 'patterns' => ['riwayat-pembayaran*']],
                    ['label' => 'Data Tagihan Sales', 'icon' => 'local_shipping', 'url' => '/data-tagihan', 'patterns' => ['data-tagihan*']],
                ],
            ],
            [
                'label' => 'Persediaan',
                'icon' => 'inventory',
                'items' => [
                    ['label' => 'Stock Adjustment', 'icon' => 'rule', 'url' => '/adjustment', 'patterns' => ['adjustment*']],
                    ['label' => 'Laporan Stok', 'icon' => 'fact_check', 'url' => '/inventory-report', 'patterns' => ['inventory-report*']],
                ],
            ],
            [
                'label' => 'Laporan',
                'icon' => 'analytics',
                'items' => [
                    ['label' => 'Laporan Keuangan', 'icon' => 'monitoring', 'url' => '/reports', 'patterns' => ['reports*']],
                ],
            ],
        ];

        $isActiveMenu = function (array $item): bool {
            foreach ($item['patterns'] as $pattern) {
                if (request()->is($pattern)) {
                    return true;
                }
            }

            return false;
        };

        $isActiveGroup = function (array $group) use ($isActiveMenu): bool {
            foreach ($group['items'] as $item) {
                if ($isActiveMenu($item)) {
                    return true;
                }
            }

            return false;
        };
    @endphp

    <aside aria-label="Modul utama" class="hidden lg:flex lg:flex-col lg:items-center w-14 h-full bg-primary text-on-primary py-3.5 gap-4 shrink-0">
        <a href="{{ url('/dashboard') }}" aria-label="Dashboard" class="w-9 h-9 rounded-sm {{ $isActiveMenu($dashboardItem) ? 'bg-primary-container text-on-primary-container' : 'text-inverse-primary hover:bg-secondary' }} flex items-center justify-center shrink-0 transition-colors">
            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">dashboard</span>
        </a>
        <div class="w-6 h-px bg-on-primary opacity-30"></div>
        <nav class="flex-1 flex flex-col items-center gap-2">
            @php $railIcons = ['database', 'swap_horiz', 'inventory_2', 'bar_chart']; @endphp
            @foreach ($menuGroups as $railIndex => $railGroup)
                <a href="{{ url($railGroup['items'][0]['url']) }}" aria-label="{{ $railGroup['label'] }}" title="{{ $railGroup['label'] }}" class="w-9 h-9 rounded-sm {{ $isActiveGroup($railGroup) ? 'bg-primary-container text-on-primary-container' : 'text-inverse-primary hover:bg-secondary' }} flex items-center justify-center transition-colors">
                    <span class="material-symbols-outlined text-[20px]">{{ $railIcons[$railIndex] ?? $railGroup['icon'] }}</span>
                </a>
            @endforeach
        </nav>
        <a href="{{ url('/settings') }}" aria-label="Pengaturan" title="Pengaturan" class="w-9 h-9 rounded-sm text-inverse-primary hover:bg-secondary flex items-center justify-center transition-colors duration-150">
            <span class="material-symbols-outlined text-[20px]">settings</span>
        </a>
    </aside>

    <aside id="desktopSidebar" class="hidden md:flex flex-col h-full w-[216px] bg-surface-container-lowest border-r border-outline-variant shrink-0">
        <div class="px-lg mb-lg">
            <div class="flex items-center gap-md">
                <div class="min-w-0">
                    <h1 class="font-headline-md text-headline-md font-bold text-primary leading-tight truncate">TB INDOSATU</h1>
                    <p class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-widest truncate">Building Materials</p>
                </div>
            </div>
        </div>

        <nav aria-label="Navigasi utama" class="flex-1 space-y-4 overflow-y-auto hide-scrollbar p-4">
            @php $dashboardActive = $isActiveMenu($dashboardItem); @endphp
            <div class="space-y-0.5">
                <p class="px-2 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Menu Utama</p>
                <a href="{{ url($dashboardItem['url']) }}" class="flex items-center pl-5 pr-2 py-1.5 rounded text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                    <span class="inline-block pb-0.5 border-b-2 {{ $dashboardActive ? 'border-primary font-label text-label-md text-on-surface' : 'border-transparent font-body text-body-sm' }}">Dashboard</span>
                </a>
            </div>

            @foreach ($menuGroups as $group)
                <div class="space-y-0.5">
                    <p class="px-2 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $group['label'] }}</p>
                    @foreach ($group['items'] as $item)
                        @php $active = $isActiveMenu($item); @endphp
                        <a href="{{ url($item['url']) }}" class="flex items-center pl-5 pr-2 py-1.5 rounded text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                            <span class="inline-block pb-0.5 border-b-2 {{ $active ? 'border-primary font-label text-label-md text-on-surface' : 'border-transparent font-body text-body-sm' }}">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>

    <div id="mobileSidebar" class="fixed inset-0 z-[80] hidden md:hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="toggleMobileSidebar(false)"></div>
        <aside class="relative flex flex-col h-full w-72 bg-surface-container-lowest border-r border-outline-variant py-lg shadow-2xl">
            <div class="px-lg mb-lg flex items-center justify-between">
                <div class="flex items-center gap-md">
                    <img src="{{ asset('logo.png') }}" alt="Logo Toko Bangunan 39" class="w-10 h-10 rounded-md flex items-center justify-center text-on-primary"/>
                    <!-- <div class="w-10 h-10 rounded-md flex items-center justify-center text-on-primary">
                        
                    </div> -->
                    <div>
                        <h1 class="font-headline-md text-headline-md font-bold text-primary leading-tight">TB INDOSATU</h1>
                        <p class="font-label-md text-[10px] text-on-surface-variant uppercase tracking-widest">Management</p>
                    </div>
                </div>
                <button class="p-2 rounded hover:bg-surface-container-high" onclick="toggleMobileSidebar(false)" type="button">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <nav aria-label="Navigasi utama" class="flex-1 space-y-4 overflow-y-auto hide-scrollbar p-4">
                @php $dashboardActive = $isActiveMenu($dashboardItem); @endphp
                <div class="space-y-0.5">
                    <p class="px-2 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Menu Utama</p>
                    <a href="{{ url($dashboardItem['url']) }}" class="flex items-center pl-5 pr-2 py-1.5 rounded text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                        <span class="inline-block pb-0.5 border-b-2 {{ $dashboardActive ? 'border-primary font-label text-label-md text-on-surface' : 'border-transparent font-body text-body-sm' }}">Dashboard</span>
                    </a>
                </div>

                @foreach ($menuGroups as $group)
                    <div class="space-y-0.5">
                        <p class="px-2 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $group['label'] }}</p>
                        @foreach ($group['items'] as $item)
                            @php $active = $isActiveMenu($item); @endphp
                            <a href="{{ url($item['url']) }}" class="flex items-center pl-5 pr-2 py-1.5 rounded text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                                <span class="inline-block pb-0.5 border-b-2 {{ $active ? 'border-primary font-label text-label-md text-on-surface' : 'border-transparent font-body text-body-sm' }}">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>
    </div>

    <main class="flex-1 flex flex-col min-w-0 bg-background overflow-hidden relative">
        <header class="sticky top-0 z-20 flex items-center justify-between w-full h-16 px-5 lg:px-8 bg-surface-container-lowest border-b border-outline-variant gap-4 shrink-0">
            <div class="flex items-center gap-4 min-w-0">
                <button
                    id="desktopSidebarToggle"
                    class="hidden md:inline-flex w-9 h-9 items-center justify-center rounded bg-surface-container-low border border-outline-variant text-on-surface-variant hover:text-on-surface transition-colors shrink-0"
                    type="button"
                    onclick="toggleDesktopSidebar()"
                    aria-controls="desktopSidebar"
                    aria-expanded="true"
                    title="Sembunyikan sidebar"
                >
                    <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                </button>

                <button class="md:hidden w-9 h-9 inline-flex items-center justify-center rounded bg-surface-container-low border border-outline-variant text-on-surface-variant" onclick="toggleMobileSidebar(true)" type="button">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
                <div class="min-w-0">
                    <!-- <h2 class="font-headline text-title-md text-on-surface leading-tight truncate">@yield('page_title', 'Dashboard')</h2>
                    <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider truncate">Toko Bangunan 39</p> -->
                </div>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <a href="{{ route('sales.create') }}" data-no-spa class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-secondary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Transaksi Baru</span>
                </a>
                <div class="h-8 w-[1px] bg-outline-variant hidden sm:block"></div>
                <div class="relative inline-block text-left" id="userProfileDropdown">
    
    <div onclick="toggleUserDropdown()" class="flex items-center gap-2 cursor-pointer hover:bg-surface-container-low p-1 rounded transition-colors select-none">
        <div class="w-8 h-8 rounded-sm bg-primary text-on-primary font-label text-label-md flex items-center justify-center shrink-0">

            {{ $activeInitial }}
        </div>
        <div class="hidden lg:block text-left leading-tight">
            <p class="font-label text-label-md text-on-surface">{{ $activeUserName }}</p>
            <p class="font-label text-label-sm text-secondary flex items-center gap-1 uppercase">
                <!-- <span class="w-1.5 h-1.5 rounded-md bg-success inline-block"></span> -->
                Online
            </p>
        </div>
        <span class="material-symbols-outlined text-[16px] text-outline transition-transform duration-200" id="dropdownArrow">expand_more</span>
    </div>

    <div class="absolute right-0 mt-2 w-52 bg-surface-container-lowest border border-outline-variant rounded-md shadow-xl p-xs hidden opacity-0 translate-y-2 transition-all duration-200 z-50 origin-top-right" id="dropdownMenu">
        <div class="space-y-1">
                        <a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded cursor-pointer" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined text-[20px]">account_circle</span>
                <span class="font-label-md text-label-md">Edit Profil</span>
            </a>
            
<a class="flex items-center gap-md px-md py-sm text-on-surface-variant hover:bg-surface-container-high transition-all rounded cursor-pointer" href="{{ route('settings.index') }}">
                <span class="material-symbols-outlined text-[20px]">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
            
            <div class="border-t border-outline-variant my-xs"></div>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center gap-md px-md py-sm text-error hover:bg-error-container/40 transition-all rounded cursor-pointer text-left">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span class="font-label-md text-label-md">Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>
            </div>
        </header>

        <section id="spa-content" class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop space-y-lg hide-scrollbar">
            @if (session('success'))
                <x-ui.alert type="success">{{ session('success') }}</x-ui.alert>
            @endif

            @if (session('error'))
                <x-ui.alert type="error">{{ session('error') }}</x-ui.alert>
            @endif

            @if (session('warning'))
                <x-ui.alert type="warning">{{ session('warning') }}</x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert type="error">{{ $errors->first() }}</x-ui.alert>
            @endif

            @yield('content')
        </section>
    </main>

    <script>
        const DESKTOP_SIDEBAR_STORAGE_KEY = 'tb39.desktopSidebarCollapsed';

        function setDesktopSidebarState(collapsed, persist = true) {
            const sidebar = document.getElementById('desktopSidebar');
            const toggleButton = document.getElementById('desktopSidebarToggle');
            const toggleIcon = document.getElementById('desktopSidebarToggleIcon');

            if (!sidebar || !toggleButton || !toggleIcon) {
                return;
            }

            sidebar.classList.toggle('desktop-sidebar-collapsed', collapsed);
            toggleIcon.textContent = collapsed ? 'menu' : 'menu_open';
            toggleButton.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            toggleButton.setAttribute(
                'title',
                collapsed ? 'Tampilkan sidebar' : 'Sembunyikan sidebar'
            );

            if (persist) {
                try {
                    window.localStorage.setItem(
                        DESKTOP_SIDEBAR_STORAGE_KEY,
                        collapsed ? '1' : '0'
                    );
                } catch (error) {
                    console.warn('Status sidebar tidak dapat disimpan.', error);
                }
            }
        }

        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('desktopSidebar');

            if (!sidebar) {
                return;
            }

            const willCollapse = !sidebar.classList.contains(
                'desktop-sidebar-collapsed'
            );

            setDesktopSidebarState(willCollapse);
        }

        function restoreDesktopSidebarState() {
            let collapsed = false;

            try {
                collapsed =
                    window.localStorage.getItem(
                        DESKTOP_SIDEBAR_STORAGE_KEY
                    ) === '1';
            } catch (error) {
                console.warn('Status sidebar tidak dapat dibaca.', error);
            }

            setDesktopSidebarState(collapsed, false);
        }

        function toggleMobileSidebar(show) {
            const sidebar = document.getElementById('mobileSidebar');
            if (!sidebar) return;
            if (show) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('block');
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('block');
            }
        }
        function toggleUserDropdown() {
        const menu = document.getElementById('dropdownMenu');
        const arrow = document.getElementById('dropdownArrow');
        
        if (menu.classList.contains('hidden')) {
            // Buka Dropdown
            menu.classList.remove('hidden');
            // Sedikit delay agar animasi transisi Tailwind berjalan lancar
            setTimeout(() => {
                menu.classList.remove('opacity-0', 'translate-y-2');
            }, 10);
            if (arrow) arrow.classList.add('rotate-180');
        } else {
            // Tutup Dropdown
            closeUserDropdown();
        }
    }

    function closeUserDropdown() {
        const menu = document.getElementById('dropdownMenu');
        const arrow = document.getElementById('dropdownArrow');
        
        if (menu && !menu.classList.contains('hidden')) {
            menu.classList.add('opacity-0', 'translate-y-2');
            if (arrow) arrow.classList.remove('rotate-180');
            
            // Tunggu transisi selesai sebelum menambahkan class hidden kembali
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 200);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        restoreDesktopSidebarState();
    });

    // Menutup dropdown secara otomatis jika pengguna mengklik area luar menu
    document.addEventListener('click', function(event) {
        const dropdownContainer = document.getElementById('userProfileDropdown');
        if (dropdownContainer && !dropdownContainer.contains(event.target)) {
            closeUserDropdown();
        }
    });
    </script>
    <div id="spa-modals">@stack('modals')</div>
    <div id="spa-scripts">@stack('scripts')</div>
</body>
</html>
