@extends('layouts.app')

@section('title', 'Data Tagihan Sales | Toko Bangunan 39')

@section('content')
<!-- Wrapper Halaman Internal -->
<div class="flex flex-col gap-lg flex-1 w-full max-w-[1440px] mx-auto">

    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
        <div>
            <h1 class="font-headline text-headline-lg text-on-surface">Data Tagihan Sales</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-0.5">Kelola penugasan penagihan sales, cetak surat jalan tagihan harian, dan proses setoran pelunasan invoice.</p>
        </div>

        <div class="flex flex-wrap items-center gap-md shrink-0">
            <button type="button" id="btn-export-excel" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-surface-container-lowest text-on-surface border border-outline-variant hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">download</span>
                <span class="font-label text-label-md whitespace-nowrap">Export Excel</span>
            </button>
            <a href="{{ route('data-tagihan.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-primary text-on-primary hover:bg-secondary transition-colors">
                <span class="material-symbols-outlined text-[18px] text-primary-container" aria-hidden="true">add</span>
                <span class="font-label text-label-md whitespace-nowrap">Buat Tagihan Baru</span>
            </a>
        </div>
    </section>

    <section aria-label="Ringkasan Tagihan Sales" class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-md flex flex-col justify-between gap-md">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Total Lembaran Tagihan</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-primary-container inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">description</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ number_format($totalSheets, 0, ',', '.') }} Dokumen</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Lembar tagihan sales tercatat</p>
            </div>
        </article>

        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-md flex flex-col justify-between gap-md">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nominal Tagihan Dibawa</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">Rp {{ number_format($totalNominalDibawa, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-on-warning-container mt-1">Menunggu setoran pelunasan</p>
            </div>
        </article>

        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-md flex flex-col justify-between gap-md">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Total Setoran Terkumpul</h2>
                <span class="w-8 h-8 rounded-sm bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">payments</span>
                </span>
            </header>
            <div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">Rp {{ number_format($totalNominalSelesai, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-on-success-container mt-1">Pelunasan tagihan selesai</p>
            </div>
        </article>
    </section>

    <section aria-label="Daftar Lembaran Tagihan Sales" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-md border-b border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-md">
            <form method="GET" action="{{ route('data-tagihan.index') }}" id="filter-form" class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                <div class="flex shrink-0 items-center gap-1">
                    <label for="filter-tgl-dari" class="sr-only">Tanggal Mulai</label>
                    <input type="date" id="filter-tgl-dari" name="tgl_dari" value="{{ $tglDari }}"
                        class="h-9 min-w-[132px] cursor-pointer rounded bg-surface-container-lowest border border-outline-variant px-3 font-body text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <span class="font-body text-body-sm text-on-surface-variant px-0.5">–</span>
                    <label for="filter-tgl-sampai" class="sr-only">Tanggal Akhir</label>
                    <input type="date" id="filter-tgl-sampai" name="tgl_sampai" value="{{ $tglSampai }}"
                        class="h-9 min-w-[132px] cursor-pointer rounded bg-surface-container-lowest border border-outline-variant px-3 font-body text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <label for="filter-sales" class="sr-only">Filter Salesman</label>
                <select id="filter-sales" name="sales_id"
                    class="h-9 min-w-[150px] cursor-pointer rounded bg-surface-container-lowest border border-outline-variant pl-3 pr-8 font-body text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Semua Salesman</option>
                    @foreach($salesmen as $s)
                        <option value="{{ $s->id }}" @selected((string) $salesFilter === (string) $s->id)>{{ $s->nama_sales }}</option>
                    @endforeach
                </select>

                <label for="filter-status" class="sr-only">Filter Status</label>
                <select id="filter-status" name="status"
                    class="h-9 min-w-[116px] cursor-pointer rounded bg-surface-container-lowest border border-outline-variant pl-3 pr-8 font-body text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Semua Status</option>
                    <option value="DIBAWA" @selected($statusFilter === 'DIBAWA')>Dibawa</option>
                    <option value="SELESAI" @selected($statusFilter === 'SELESAI')>Selesai</option>
                </select>

                <label for="sort-tagihan" class="sr-only">Urutkan Tagihan</label>
                <div class="relative shrink-0">
    <select id="sort-tagihan" aria-label="Urutkan Tagihan"
        class="h-9 min-w-[124px] cursor-pointer rounded bg-surface-container-lowest border border-outline-variant pl-2.5 pr-8 text-left font-label text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary"
        onchange="const url=new URL(window.location.href);url.searchParams.set('sort',this.value);window.location.href=url.toString();">
        <option value="lama_ke_baru" @selected($sortOrder === 'lama_ke_baru')>Lama-Baru</option>
        <option value="baru_ke_lama" @selected($sortOrder === 'baru_ke_lama')>Baru-Lama</option>
    </select>
</div>

                <div class="relative w-full sm:w-64">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <label for="filter-search" class="sr-only">Cari No. DO atau toko</label>
                    <input type="search" id="filter-search" name="search" value="{{ $search }}" placeholder="Cari No. DO, toko..."
                        class="w-full h-9 pl-9 pr-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" autocomplete="off">
                </div>

                <button type="submit" class="h-9 inline-flex items-center justify-center rounded bg-primary px-3.5 font-label text-label-md text-on-primary hover:bg-secondary transition-colors">Terapkan</button>
            </form>
        </div>

        <div id="tagihan-list" class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="px-md py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Tanggal</th>
                        <th scope="col" class="px-md py-3 min-w-[140px] whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No. Lembaran</th>
                        <th scope="col" class="px-md py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Sales</th>
                        <th scope="col" class="px-md py-3 font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Toko</th>
                        <th scope="col" class="px-md py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Tagihan</th>
                        <th scope="col" class="px-md py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Bayar</th>
                        <th scope="col" class="px-md py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Status</th>
                        <th scope="col" class="px-md py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($tagihanRows as $row)
                    @php
                    $tagihan = $row['tagihan'];
                    @endphp
                    <tr class="tagihan-row hover:bg-surface-container-low transition-colors">
                        <td class="px-md py-4 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">{{ optional($tagihan->tgl_dt)->translatedFormat('d M Y') ?: '-' }}</td>
                        <td class="px-md py-4 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">{{ $tagihan->no_do }}</td>
                        <td class="px-md py-4 whitespace-nowrap font-body text-body-md font-normal text-on-surface">{{ $tagihan->salesman_name }}</td>
                        <td class="px-md py-4 font-body text-body-md font-normal text-on-surface-variant">{{ $row['toko'] ?: '-' }}</td>
                        <td class="px-md py-4 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format((int) $tagihan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-md py-4 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format((int) $tagihan->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-md py-4 whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md {{ $tagihan->status === 'SELESAI' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                <span class="font-label text-label-sm">{{ $tagihan->status }}</span>
                            </span>
                        </td>
                        <td class="px-md py-4 text-right whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                    {{-- Detail --}}
                                    <a href="{{ route('data-tagihan.show', $tagihan->id) }}" title="Detail" aria-label="Detail"
                                        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant p-1.5 hover:bg-surface-container-low hover:text-primary transition-colors">
                                        <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </a>

                                    {{-- Cetak --}}
                                    <a href="{{ route('data-tagihan.print', ['id' => $tagihan->id, 'sort' => $sortOrder]) }}" target="_blank" title="Cetak" aria-label="Cetak"
                                        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant p-1.5 hover:bg-surface-container-low hover:text-primary transition-colors">
                                        <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                        </svg>
                                    </a>

                                    @if ($tagihan->status === 'DIBAWA')
                                    {{-- Setoran --}}
                                    <a href="{{ route('data-tagihan.settle', $tagihan->id) }}" title="Setoran" aria-label="Setoran"
                                        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant p-1.5 hover:bg-surface-container-low hover:text-primary transition-colors">
                                        <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                        </svg>
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('data-tagihan.destroy', $tagihan->id) }}" method="POST" class="inline-flex" onsubmit="return confirm('Hapus lembar tagihan {{ $tagihan->no_do }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" aria-label="Hapus"
                                            class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant p-1.5 hover:bg-surface-container-low hover:text-primary transition-colors">
                                            <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-md py-10 text-center font-body text-body-md font-normal text-on-surface-variant">Belum ada data tagihan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="px-md py-3 border-t border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md">
                <p id="row-count-label" class="font-body text-body-sm text-on-surface-variant tabular-nums">
                    Menampilkan {{ $tagihans->firstItem() ?? 0 }}–{{ $tagihans->lastItem() ?? 0 }} dari {{ $tagihans->total() }} lembaran tagihan
                </p>
                <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Total halaman ini: Rp {{ number_format(collect($tagihanRows)->sum(fn ($row) => (int) $row['tagihan']->total_tagihan), 0, ',', '.') }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-md">
                {{ $tagihans->links() }}

                <!-- Lompat langsung ke halaman tertentu -->
                <form method="GET" action="{{ route('data-tagihan.index') }}" class="flex items-center gap-1.5">
                    @foreach (['tgl_dari' => $tglDari, 'tgl_sampai' => $tglSampai, 'sales_id' => $salesFilter, 'status' => $statusFilter, 'search' => $search, 'sort' => $sortOrder] as $key => $value)
                        @if ($value !== null && $value !== '')
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <label for="jump-page" class="font-label text-label-md text-on-surface-variant">Halaman</label>
                    <input type="number" id="jump-page" name="page" min="1" max="{{ $tagihans->lastPage() }}" value="{{ $tagihans->currentPage() }}" class="h-8 w-16 rounded bg-surface-container-lowest border border-outline-variant px-2 text-center font-label text-label-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <button type="submit" class="h-8 rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-md text-on-surface-variant hover:bg-surface-container-low">Ke</button>
                </form>
            </div>
        </footer>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputTglDari = document.getElementById('filter-tgl-dari');
        const inputTglSampai = document.getElementById('filter-tgl-sampai');
        const selectSales = document.getElementById('filter-sales');
        const exportButton = document.getElementById('btn-export-excel');

        if (exportButton) {
            exportButton.addEventListener('click', async function() {
                const salesId = selectSales ? selectSales.value : '';
                if (!salesId) {
                    window.alert('Pilih salesman terlebih dahulu untuk export history.');
                    if (selectSales) selectSales.focus();
                    return;
                }

                const params = new URLSearchParams({
                    sales_id: salesId
                });
                if (inputTglDari && inputTglDari.value) params.set('tgl_dari', inputTglDari.value);
                if (inputTglSampai && inputTglSampai.value) params.set('tgl_sampai', inputTglSampai.value);

                const exportUrl = `{{ route('data-tagihan.export_excel', [], false) }}?${params.toString()}`;
                const salesName = selectSales.options[selectSales.selectedIndex].text
                    .replace(/\s*\([^)]*\)\s*$/, '')
                    .replace(/[^a-zA-Z0-9_-]+/g, '_')
                    .replace(/^_+|_+$/g, '') || 'Sales';
                const dateStamp = new Date().toISOString().slice(0, 10).replaceAll('-', '');
                const suggestedName = `History_Tagihan_${salesName}_${dateStamp}.xls`;

                exportButton.disabled = true;
                exportButton.classList.add('opacity-60', 'cursor-wait');

                try {
                    if ('showSaveFilePicker' in window) {
                        const fileHandle = await window.showSaveFilePicker({
                            suggestedName,
                            types: [{
                                description: 'Microsoft Excel 97-2003 Worksheet',
                                accept: {
                                    'application/vnd.ms-excel': ['.xls'],
                                },
                            }],
                        });

                        const response = await fetch(exportUrl, {
                            credentials: 'same-origin',
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-Excel-Transport': 'base64',
                            },
                        });
                        const payload = await response.json().catch(() => null);

                        if (!response.ok || !payload || !payload.content) {
                            const serverMessage = payload?.message ||
                                Object.values(payload?.errors || {}).flat()[0] ||
                                (response.redirected && response.url.includes('/login') ?
                                    'Sesi login berakhir. Muat ulang halaman lalu login kembali.' :
                                    'Server gagal membuat file Excel.');
                            throw new Error(serverMessage);
                        }

                        const binaryString = window.atob(payload.content);
                        const fileBytes = Uint8Array.from(binaryString, character => character.charCodeAt(0));
                        const fileBlob = new Blob([fileBytes], {
                            type: 'application/vnd.ms-excel',
                        });

                        const writable = await fileHandle.createWritable();
                        await writable.write(fileBlob);
                        await writable.close();
                        window.alert('Excel history tagihan berhasil disimpan.');
                    } else {
                        const downloadLink = document.createElement('a');
                        downloadLink.href = exportUrl;
                        downloadLink.download = suggestedName;
                        downloadLink.hidden = true;
                        document.body.appendChild(downloadLink);
                        downloadLink.click();
                        downloadLink.remove();
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);
                        window.alert(error.message || 'Gagal menyimpan Excel history tagihan.');
                    }
                } finally {
                    exportButton.disabled = false;
                    exportButton.classList.remove('opacity-60', 'cursor-wait');
                }
            });
        }

    });
</script>
@endsection