@extends('layouts.app')

@section('title', 'Dashboard | Toko Bangunan 39')
@section('page_title', 'Dashboard')
@section('active_page', 'dashboard')

@section('content')
@php
    $labels = array_values((array) ($chartDataLabels ?? []));
    $omset = array_values(array_map('floatval', (array) ($chartDataValues ?? [])));
    $nota = array_values(array_map('floatval', (array) ($chartNotaValues ?? [])));
    $count = max(count($labels), count($omset), count($nota));
    $maxOmset = max(1.0, (float) ($omset ? max($omset) : 1));
    $maxNota = max(1.0, (float) ($nota ? max($nota) : 1));

    $bars = [];
    $points = [];
    $circles = [];

    for ($i = 0; $i < $count; $i++) {
        $x = 88 + ($i * 80);
        $value = (float) ($omset[$i] ?? 0);
        $height = max(4, (int) round(200 * $value / $maxOmset));
        $bars[] = [
            'x' => $x,
            'y' => 230 - $height,
            'height' => $height,
            'label' => (string) ($labels[$i] ?? ''),
            'highlight' => $i === $count - 1,
        ];

        $notaY = 230 - (int) round(200 * (float) ($nota[$i] ?? 0) / $maxNota);
        $points[] = ($x + 16).','.$notaY;
        $circles[] = ['cx' => $x + 16, 'cy' => $notaY, 'highlight' => $i === $count - 1];
    }
@endphp

<div x-data="{
        activeSlide: 0,
        totalSlides: 4,
        scrollToSlide(index) {
            const track = this.$refs.sliderTrack;
            const slide = track.children[index];
            if (slide) {
                track.scrollTo({ left: slide.offsetLeft - track.offsetLeft, behavior: 'smooth' });
                this.activeSlide = index;
            }
        },
        updateActiveSlide() {
            const track = this.$refs.sliderTrack;
            const scrollLeft = track.scrollLeft;
            const slideWidth = track.children[0]?.offsetWidth || 1;
            this.activeSlide = Math.round(scrollLeft / slideWidth);
        }
    }" class="relative">

    <!-- Container Utama: Slider di HP, Grid Normal di Tablet/Desktop -->
    <section
        x-ref="sliderTrack"
        @scroll.debounce.50ms="updateActiveSlide()"
        aria-label="Ringkasan metrik hari ini"
        class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-2 scroll-smooth sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 sm:overflow-visible sm:pb-0 items-stretch [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

        <article class="min-w-[85%] shrink-0 snap-start sm:min-w-0 h-full bg-primary text-on-primary border border-primary rounded-md p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-inverse-primary">Total Omset Hari Ini</h2>
                <span class="w-8 h-8 rounded-sm bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">payments</span>
                </span>
            </header>
            <div>
                <p class="font-display text-headline-lg text-on-primary tabular-nums">Rp {{ number_format((float) ($total_omset ?? 0), 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-inverse-primary mt-1">Ringkasan penjualan hari ini</p>
            </div>
        </article>

        <article class="min-w-[85%] shrink-0 snap-start sm:min-w-0 h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Piutang Berjalan</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-primary-container inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">Rp {{ number_format((float) ($piutang_berjalan ?? 0), 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Saldo piutang belum tertagih</p>
            </div>
        </article>

        <article class="min-w-[85%] shrink-0 snap-start sm:min-w-0 h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Nota Terbit Hari Ini</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-primary-container inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ number_format((int) ($nota_terbit ?? 0), 0, ',', '.') }} Nota</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Periode {{ ($filter ?? 'mingguan') === 'bulanan' ? 'bulanan' : 'mingguan' }}</p>
            </div>
        </article>

        <article class="min-w-[85%] shrink-0 snap-start sm:min-w-0 h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Pengguna Aktif</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-primary-container inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface truncate">{{ $user_aktif ?? 'Admin' }} <span class="font-body text-body-md text-on-surface-variant">(Anda)</span></p>
                <p class="font-body text-body-sm text-on-success-container mt-1">Sesi aktif sekarang</p>
            </div>
        </article>
    </section>

    <!-- Kontrol Navigasi & Dot Indikator (Hanya Muncul di Mode HP / < sm) -->
    <div class="flex sm:hidden items-center justify-between mt-2 px-1">
        <!-- Indikator Titik (Dots) -->
        <div class="flex items-center gap-1.5">
            <template x-for="i in totalSlides" :key="i">
                <button
                    type="button"
                    @click="scrollToSlide(i - 1)"
                    :aria-label="'Slide ' + i"
                    class="h-1.5 rounded-full transition-all duration-200"
                    :class="activeSlide === (i - 1) ? 'w-5 bg-primary' : 'w-1.5 bg-outline-variant'">
                </button>
            </template>
        </div>

        <!-- Tombol Geser Kiri / Kanan -->
        <div class="flex items-center gap-1.5">
            <!-- <button
                type="button"
                @click="scrollToSlide(Math.max(0, activeSlide - 1))"
                :disabled="activeSlide === 0"
                aria-label="Sebelumnya"
                class="w-7 h-7 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface inline-flex items-center justify-center disabled:opacity-40">
                <span class="material-symbols-outlined text-[16px]">chevron_left</span>
            </button>
            <button
                type="button"
                @click="scrollToSlide(Math.min(totalSlides - 1, activeSlide + 1))"
                :disabled="activeSlide === totalSlides - 1"
                aria-label="Berikutnya"
                class="w-7 h-7 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface inline-flex items-center justify-center disabled:opacity-40">
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            </button> -->
        </div>
    </div>
</div>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    <div class="lg:col-span-8 flex flex-col gap-6">
        <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-5">
            <header class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-headline text-headline-md text-on-surface">Tren Penjualan</h2>
                    <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Perbandingan omset harian dan volume nota terbit</p>
                </div>
                <div class="inline-flex items-center p-1 rounded bg-surface-container-low border border-outline-variant gap-1">
                    <a href="?filter=mingguan" class="px-3 py-1.5 rounded transition-colors {{ ($filter ?? 'mingguan') === 'mingguan' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span class="font-label text-label-md">Mingguan</span>
                    </a>
                    <a href="?filter=bulanan" class="px-3 py-1.5 rounded transition-colors {{ ($filter ?? 'mingguan') === 'bulanan' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span class="font-label text-label-md">Bulanan</span>
                    </a>
                </div>
            </header>

            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-outline-variant">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-md bg-primary inline-block"></span>
                        <span class="font-label text-label-md text-on-surface">Omset (Rp)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-md bg-on-secondary-fixed-variant inline-block"></span>
                        <span class="font-label text-label-md text-on-surface">Jumlah Nota</span>
                    </div>
                </div>
                <p class="px-2.5 py-1 rounded-md bg-primary text-on-primary font-mono text-mono-sm tabular-nums">
                    Total {{ ($filter ?? 'mingguan') === 'bulanan' ? 'Bulan Ini' : '7 Hari' }}: Rp {{ number_format(array_sum($omset), 0, ',', '.') }} • {{ number_format(array_sum($nota), 0, ',', '.') }} Nota
                </p>
            </div>

            <div class="w-full overflow-x-auto">
                <svg viewBox="0 0 680 280" class="w-full h-auto min-w-[480px]" role="img" aria-label="Grafik tren penjualan">
                    @foreach ([30, 80, 130, 180] as $gridY)
                        <line x1="64" y1="{{ $gridY }}" x2="624" y2="{{ $gridY }}" stroke="#e2e6dc" stroke-dasharray="3 3"></line>
                    @endforeach
                    <line x1="64" y1="230" x2="624" y2="230" stroke="#d8ddd1"></line>

                    @foreach ([['Rp 1,0jt', 34], ['Rp 750rb', 84], ['Rp 500rb', 134], ['Rp 250rb', 184], ['Rp 0', 234]] as $axis)
                        <text x="54" y="{{ $axis[1] }}" text-anchor="end" fill="#4a5244" font-family="Spline Sans Mono, monospace" font-size="11">{{ $axis[0] }}</text>
                    @endforeach
                    @foreach (['4 Nota' => 34, '3' => 84, '2' => 134, '1' => 184, '0' => 234] as $label => $axisY)
                        <text x="634" y="{{ $axisY }}" text-anchor="start" fill="#133685" font-family="Spline Sans Mono, monospace" font-size="11">{{ $label }}</text>
                    @endforeach

                    @foreach ($bars as $bar)
                        <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="32" height="{{ $bar['height'] }}" rx="6" fill="{{ $bar['highlight'] ? '#133562' : '#133685' }}" opacity="{{ $bar['highlight'] ? '1' : '0.88' }}"></rect>
                    @endforeach

                    @if (count($points) > 1)
                        <polyline fill="none" stroke="#db191d" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="{{ implode(' ', $points) }}"></polyline>
                    @endif
                    @foreach ($circles as $circle)
                        <circle cx="{{ $circle['cx'] }}" cy="{{ $circle['cy'] }}" r="4.5" fill="{{ $circle['highlight'] ? '#ffffff' : '#ffffff' }}" stroke="{{ $circle['highlight'] ? '#133562' : '#133562' }}" stroke-width="2"></circle>
                    @endforeach

                    @foreach ($bars as $bar)
                        <text x="{{ $bar['x'] + 16 }}" y="254" text-anchor="middle" fill="{{ $bar['highlight'] ? '#133562' : '#4a5244' }}" font-family="Instrument Sans, sans-serif" font-size="12" font-weight="{{ $bar['highlight'] ? '700' : '500' }}">{{ $bar['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </article>

        <article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col flex-1">
            <header class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 border-b border-outline-variant">
                <div>
                    <h2 class="font-headline text-headline-md text-on-surface">Pembayaran Terbaru</h2>
                    <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Pembayaran piutang tempo terbaru</p>
                </div>
                <a href="{{ route('riwayat-pembayaran.index') }}" class="px-2.5 py-1 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90 transition-opacity">Lihat Semua</a>
            </header>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Toko</th>
                            <th scope="col" class="px-5 py-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">No. Inv</th>
                            <th scope="col" class="px-5 py-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Sales</th>
                            <th scope="col" class="px-5 py-3 font-label text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($pembayaranTerbaru as $item)
                            <tr>
                                <td class="px-5 py-3 font-body text-body-sm text-on-surface">{{ $item->salesOrder?->nama_pelanggan ?? '-' }}</td>
                                <td class="px-5 py-3 font-mono text-mono-sm text-secondary font-medium whitespace-nowrap">#{{ $item->salesOrder?->no_invoice ?? '-' }}</td>
                                <td class="px-5 py-3 font-body text-body-sm text-on-surface-variant">{{ $item->salesOrder?->sales?->nama_sales ?? '-' }}</td>
                                <td class="px-5 py-3 font-body text-body-sm text-on-surface tabular-nums text-right whitespace-nowrap">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center font-body text-body-sm text-on-surface-variant">Belum ada pembayaran piutang tempo terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </div>

    <div class="lg:col-span-4 flex flex-col gap-6">
        <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-5">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-headline text-headline-md text-on-surface">Stok Kritis</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-on-secondary-fixed-variant">
                    <span class="font-label text-label-sm">PERINGATAN</span>
                </span>
            </header>

            <div class="bg-surface-container-low border border-outline-variant rounded p-5 flex flex-col items-center text-center gap-1">
                @forelse(($stok_kritis ?? []) as $stok)
                    <div class="w-full flex justify-between items-center gap-2 py-2 border-b border-outline-variant last:border-0">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="material-symbols-outlined text-[18px] text-secondary shrink-0">warning</span>
                            <span class="font-body text-body-sm truncate">{{ $stok->nama_barang ?? 'Barang' }}</span>
                        </div>
                        <span class="font-label text-label-md text-on-surface whitespace-nowrap">{{ (int) ($stok->sisa_stok ?? 0) }} {{ $stok->satuan ?? 'Unit' }}</span>
                    </div>
                @empty
                    <!-- <span class="material-symbols-outlined text-[24px] text-secondary">verified</span> -->
                    <p class="font-label text-label-lg text-on-surface">Belum ada data stok kritis.</p>
                    <p class="font-body text-body-sm text-on-surface-variant">Semua barang berada di atas batas minimum.</p>
                @endforelse
            </div>

            <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                <a href="{{ url('/product') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-primary hover:underline">
                    Kelola Inventori
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </footer>
        </article>

        <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-5 flex flex-col gap-4 flex-1">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-headline text-headline-md text-on-surface">Transaksi Terbaru</h2>
                <a href="{{ url('/sales') }}" class="px-2.5 py-1 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90">Lihat Semua</a>
            </header>

            <ul class="divide-y divide-outline-variant">
                @forelse(($transaksi_terbaru ?? []) as $trx)
                    @php
                        $isLunas = strtolower((string) ($trx->status ?? 'Lunas')) === 'lunas';
                        $trxDate = $trx->tgl_transaksi ? \Illuminate\Support\Carbon::parse($trx->tgl_transaksi)->format('d M Y H:i') : '-';
                    @endphp
                    <li class="py-4 first:pt-0 last:pb-0 flex items-start gap-4">
                        <!-- <span class="w-8 h-8 rounded-sm {{ $isLunas ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }} inline-flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-[18px]">{{ $isLunas ? 'check_circle' : 'schedule' }}</span>
                        </span> -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="font-mono text-mono-sm text-on-surface truncate">{{ $trx->no_invoice ?? 'NO-INVOICE' }}</p>
                                <p class="font-headline text-title-md text-on-surface tabular-nums shrink-0">Rp {{ number_format((float) ($trx->total_belanja ?? 0), 0, ',', '.') }}</p>
                            </div>
                            <p class="font-label text-label-md text-on-surface mt-0.5 truncate">{{ $trx->nama_pelanggan ?? 'Pelanggan' }}</p>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $trxDate }} • {{ $trx->metode_bayar ?? '-' }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md {{ $isLunas ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                    <span class="font-label text-label-sm">{{ strtoupper((string) ($trx->status ?? '-')) }}</span>
                                </span>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-center text-on-surface-variant">Belum ada transaksi terbaru.</li>
                @endforelse
            </ul>
        </article>
    </div>
</section>
@endsection
