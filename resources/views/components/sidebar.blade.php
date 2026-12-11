<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Gabungan — TB INDOSATU</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        /** @type {import('tailwindcss').Config} */
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'success': '#65A30D',
                        'on-success': '#1B2814',
                        'success-container': '#ECFCCB',
                        'on-success-container': '#1B2814',
                        'warning': '#B45309',
                        'on-warning': '#FFFFFF',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#78350F',
                        'light-primary': '#1B2814',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#A3E635',
                        'light-on-primary-container': '#1B2814',
                        'light-secondary': '#3F6212',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#ECFCCB',
                        'light-on-secondary-container': '#1B2814',
                        'light-tertiary': '#611E00',
                        'light-on-tertiary': '#FFFFFF',
                        'light-tertiary-container': '#FFDBCE',
                        'light-on-tertiary-container': '#380D00',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#F7F8F5',
                        'light-on-background': '#161A14',
                        'light-surface': '#F7F8F5',
                        'light-surface-dim': '#E2E6DC',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F2F5EE',
                        'light-surface-container': '#EBF0E5',
                        'light-surface-container-high': '#E2E6DC',
                        'light-surface-container-highest': '#D8DDD1',
                        'light-on-surface': '#161A14',
                        'light-surface-variant': '#ECFCCB',
                        'light-on-surface-variant': '#4A5244',
                        'light-outline': '#6E7668',
                        'light-outline-variant': '#E2E6DC',
                        'light-inverse-surface': '#1B2814',
                        'light-inverse-on-surface': '#F7F8F5',
                        'light-inverse-primary': '#BEF264',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '12px',
                        'lg': '16px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '12px',
                        'gutter-lg': '20px',
                        'gutter-xl': '24px',
                        'section': '32px',
                        'page-margin': '28px',
                    },
                    fontFamily: {
                        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'body': ['"Instrument Sans"', 'sans-serif'],
                        'label': ['"Instrument Sans"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['36px', {
                            lineHeight: '44px',
                            letterSpacing: '-0.75px',
                            fontWeight: '700'
                        }],
                        'display-lg-mobile': ['28px', {
                            lineHeight: '36px',
                            letterSpacing: '-0.5px',
                            fontWeight: '700'
                        }],
                        'headline-lg': ['24px', {
                            lineHeight: '32px',
                            letterSpacing: '-0.4px',
                            fontWeight: '700'
                        }],
                        'headline-md': ['18px', {
                            lineHeight: '24px',
                            letterSpacing: '-0.2px',
                            fontWeight: '600'
                        }],
                        'title-md': ['15px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'body-md': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'body-sm': ['13px', {
                            lineHeight: '18px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'label-lg': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'label-md': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.1px',
                            fontWeight: '600'
                        }],
                        'label-sm': ['11px', {
                            lineHeight: '14px',
                            letterSpacing: '0.3px',
                            fontWeight: '600'
                        }],
                        'mono-sm': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0px',
                            fontWeight: '500'
                        }],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                        'surface-enter': '200ms',
                        'surface-exit': '140ms',
                    },
                    transitionDelay: {
                        'state-change': '0ms',
                        'surface-enter': '0ms',
                        'surface-exit': '0ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
        if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700&amp;family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased">

    <div class="inline-flex min-h-[884px] bg-light-surface-container-lowest border-r border-light-outline-variant" data-stitch-vh="min-h-[884px]===min-h-screen">

        <!-- Far-Left Slim Dark Olive Module Rail -->
        <aside aria-label="Modul utama" class="flex flex-col items-center w-14 min-h-[884px] bg-light-primary text-light-on-primary py-3.5 gap-gutter-md shrink-0" data-stitch-vh="min-h-[884px]===min-h-screen">
            <div class="w-9 h-9 rounded-sm bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 20L12 4L20 20"></path>
                    <path d="M8 14H16"></path>
                </svg>
            </div>

            <div class="w-6 h-px bg-light-outline my-1 opacity-40" aria-hidden="true"></div>

            <nav aria-label="Modul utama" class="flex-1 flex flex-col items-center gap-gutter-sm">
                <a href="#dashboard" data-module-item="" aria-label="Dashboard" aria-current="page" class="w-9 h-9 rounded-sm bg-light-primary-container text-light-on-primary-container flex items-center justify-center transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                </a>
                <a href="#master-data" data-module-item="" aria-label="Master Data" class="w-9 h-9 rounded-sm text-light-inverse-primary hover:bg-light-secondary flex items-center justify-center transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]">database</span>
                </a>
                <a href="#transaksi" data-module-item="" aria-label="Transaksi" class="w-9 h-9 rounded-sm text-light-inverse-primary hover:bg-light-secondary flex items-center justify-center transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                </a>
                <a href="#persediaan" data-module-item="" aria-label="Persediaan" class="w-9 h-9 rounded-sm text-light-inverse-primary hover:bg-light-secondary flex items-center justify-center transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                </a>
                <a href="#laporan" data-module-item="" aria-label="Laporan" class="w-9 h-9 rounded-sm text-light-inverse-primary hover:bg-light-secondary flex items-center justify-center transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]">bar_chart</span>
                </a>
            </nav>

            <a href="#pengaturan" data-module-item="" aria-label="Pengaturan" class="w-9 h-9 rounded-sm text-light-inverse-primary hover:bg-light-secondary flex items-center justify-center transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-[20px]">settings</span>
            </a>
        </aside>

        <!-- Secondary White Navigation Sidebar -->
        <aside aria-label="Navigasi sidebar" class="flex flex-col w-[232px] min-h-[884px] bg-light-surface-container-lowest shrink-0" data-stitch-vh="min-h-[884px]===min-h-screen">

            <!-- Brand Lockup -->
            <div class="h-16 px-gutter-lg flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant shrink-0">
                <div class="min-w-0">
                    <p class="font-headline text-title-md text-light-on-surface leading-tight" data-design-text-token="title-md">TB INDOSATU</p>
                </div>
            </div>

            <!-- Flat All-Visible Navigation Links (No Icons, No Dropdowns) -->
            <nav id="sidebar-nav" aria-label="Navigasi utama" class="flex-1 p-gutter-md flex flex-col gap-gutter-md">

                <!-- Menu Utama -->
                <div class="flex flex-col gap-gutter-xs">
                    <p class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Menu Utama</p>
                    <a href="#dashboard" data-nav-item="" aria-current="page" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-light-primary font-label text-label-md" data-design-text-token="label-md">Dashboard</span>
                    </a>
                </div>

                <!-- Master Data -->
                <div class="flex flex-col gap-gutter-xs">
                    <p class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Master Data</p>
                    <a href="#master-pelanggan" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Master Pelanggan</span>
                    </a>
                    <a href="#master-barang" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Master Barang</span>
                    </a>
                    <a href="#supplier-sales" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Supplier &amp; Sales</span>
                    </a>
                    <a href="#master-harga" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Master Harga</span>
                    </a>
                </div>

                <!-- Transaksi -->
                <div class="flex flex-col gap-gutter-xs">
                    <p class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Transaksi</p>
                    <a href="#transaksi-penjualan" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Transaksi Penjualan</span>
                    </a>
                    <a href="#pembelian-restock" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Pembelian / Restock</span>
                    </a>
                    <a href="#piutang" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Piutang</span>
                    </a>
                    <a href="#data-tagihan-sales" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Data Tagihan Sales</span>
                    </a>
                    <a href="#history-print" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">History Print</span>
                    </a>
                </div>

                <!-- Persediaan -->
                <div class="flex flex-col gap-gutter-xs">
                    <p class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Persediaan</p>
                    <a href="#stock-adjustment" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Stock Adjustment</span>
                    </a>
                    <a href="#laporan-stok" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Laporan Stok</span>
                    </a>
                </div>

                <!-- Laporan -->
                <div class="flex flex-col gap-gutter-xs">
                    <p class="px-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Laporan</p>
                    <a href="#laporan-keuangan" data-nav-item="" class="flex items-center pl-gutter-lg pr-gutter-sm py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface transition-colors duration-state-change ease-state-change">
                        <span data-nav-label="" class="inline-block pb-0.5 border-b-2 border-transparent font-body text-body-sm" data-design-text-token="body-sm">Laporan Keuangan</span>
                    </a>
                </div>

            </nav>

            <!-- Store Shift Status Footer -->
            <div class="p-gutter-md border-t border-light-outline-variant shrink-0">
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-gutter-sm">


                </div>
            </div>

        </aside>

    </div>

    <script>
        (function() {
            const moduleItems = Array.from(document.querySelectorAll('[data-module-item]'));
            moduleItems.forEach((item) => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    moduleItems.forEach((el) => {
                        el.removeAttribute('aria-current');
                        el.classList.remove('bg-light-primary-container', 'text-light-on-primary-container');
                        el.classList.add('text-light-inverse-primary', 'hover:bg-light-secondary');
                        const glyph = el.querySelector('.material-symbols-outlined');
                        if (glyph) glyph.style.fontVariationSettings = '';
                    });

                    item.setAttribute('aria-current', 'page');
                    item.classList.add('bg-light-primary-container', 'text-light-on-primary-container');
                    item.classList.remove('text-light-inverse-primary', 'hover:bg-light-secondary');
                    const activeGlyph = item.querySelector('.material-symbols-outlined');
                    if (activeGlyph) activeGlyph.style.fontVariationSettings = "'FILL' 1";
                });
            });

            const navItems = Array.from(document.querySelectorAll('[data-nav-item]'));
            navItems.forEach((item) => {
                item.addEventListener('click', (e) => {
                    e.preventDefault();
                    navItems.forEach((el) => {
                        el.removeAttribute('aria-current');
                        el.classList.remove('text-light-on-surface');
                        el.classList.add('text-light-on-surface-variant');
                        const label = el.querySelector('[data-nav-label]');
                        if (label) {
                            label.classList.remove('font-label', 'text-label-md', 'border-light-primary');
                            label.classList.add('font-body', 'text-body-sm', 'border-transparent');
                        }
                    });

                    item.setAttribute('aria-current', 'page');
                    item.classList.add('text-light-on-surface');
                    item.classList.remove('text-light-on-surface-variant');
                    const activeLabel = item.querySelector('[data-nav-label]');
                    if (activeLabel) {
                        activeLabel.classList.remove('font-body', 'text-body-sm', 'border-transparent');
                        activeLabel.classList.add('font-label', 'text-label-md', 'border-light-primary');
                    }
                });
            });
        })();
    </script>


</body>

</html>