@extends('layouts.app')

@section('title', 'Transaksi Penjualan | Toko Bangunan 39')

@section('content')
@php
    $salesRefundColumnReady = \Illuminate\Support\Facades\Schema::hasColumn('tbl_penjualan', 'refund_at');
@endphp
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="font-headline text-headline-lg text-on-surface">Riwayat Penjualan</h1>
        <p class="font-body text-body-md text-on-surface-variant mt-0.5 text-balance">
            Kelola transaksi material harian, harga segmen, pembayaran, dan stok secara terintegrasi.
        </p>
    </div>

    <div class="flex items-center shrink-0">
        <a href="{{ route('sales.create') }}"
            class="inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2 text-on-primary hover:bg-secondary transition-colors">
            <span class="material-symbols-outlined text-[18px] text-primary-container">add</span>
            <span class="font-label text-label-lg">Transaksi Baru</span>
        </a>
    </div>
</div>

<section aria-label="Daftar Riwayat Penjualan" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
    {{-- Search dan filter tanggal --}}
    <form id="sales-filter-form" method="GET" action="{{ route('sales.index') }}"
        class="p-4 border-b border-outline-variant bg-surface-container-low grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
        <div class="md:col-span-5 relative">
            <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
            <label for="sales-search" class="sr-only">Cari invoice, customer, atau kasir</label>
            <input id="sales-search" name="search" value="{{ $search }}"
                placeholder="Cari invoice, customer, atau kasir..." type="search" autocomplete="off"
                class="w-full h-9 pl-9 pr-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="md:col-span-2">
            <label for="sales-date-from" class="sr-only">Tanggal mulai</label>
            <input id="sales-date-from" name="date_from" value="{{ $dateFrom }}" type="date"
                class="w-full h-9 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="md:col-span-2">
            <label for="sales-date-to" class="sr-only">Tanggal akhir</label>
            <input id="sales-date-to" name="date_to" value="{{ $dateTo }}" type="date"
                class="w-full h-9 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
        </div>

        <div class="md:col-span-3 flex items-center justify-end">
            <button type="submit"
                class="inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2 text-on-primary hover:bg-secondary transition-colors">
                <span class="material-symbols-outlined text-[18px] text-primary-container">filter_alt</span>
                <span class="font-label text-label-lg">Terapkan</span>
            </button>
        </div>
    </form>

    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse" id="historyTable">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-container-low">
                    <th scope="col" class="px-4 py-3 w-12 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No</th>
                    <th scope="col" class="px-4 py-3 min-w-[155px] whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Invoice No</th>
                    <th scope="col" class="px-4 py-3 min-w-[140px] whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Date</th>
                    <th scope="col" class="px-4 py-3 min-w-[170px] whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Customer</th>
                    <th scope="col" class="px-4 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Type</th>
                    <th scope="col" class="px-4 py-3 min-w-[130px] text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Total Amount</th>
                    <th scope="col" class="px-4 py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Jml Print</th>
                    <th scope="col" class="px-4 py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-outline-variant">
                @forelse ($salesHistory as $key => $history)
                @php
                    $isHistoryRefunded = $salesRefundColumnReady && ! blank($history->refund_at);
                @endphp
                <tr class="hover:bg-surface-container-low transition-colors {{ $isHistoryRefunded ? 'opacity-75' : '' }}">
                    <td class="px-4 py-4 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                        {{ $salesHistory->firstItem() + $key }}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                        {{ $history->no_invoice }}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                        {{ optional($history->tgl_transaksi)->format('d M Y') }}
                    </td>

                    <td class="px-4 py-4 font-body text-body-md font-normal text-on-surface">
                        <p class="font-label text-label-md text-on-surface whitespace-nowrap">{{ $history->nama_pelanggan }}</p>
                        <!-- <p class="font-body text-body-sm text-on-surface-variant whitespace-nowrap">{{ $history->cashier_name ?: '-' }}</p> -->
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap font-body text-body-md font-normal text-on-surface-variant">
                        {{ \Illuminate\Support\Str::title($history->tipe_pelanggan) }}
                    </td>


                    <td class="px-4 py-4 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                        Rp {{ number_format((int) $history->total_belanja, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-4 text-center whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                        @if ($isHistoryRefunded)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-error-container text-on-error-container">
                                <span class="font-label text-label-sm">Refund</span>
                            </span>
                        @elseif ($history->status === 'Lunas')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-success-container text-on-success-container">
                                <span class="font-label text-label-sm">Lunas</span>
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-warning-container text-on-warning-container">
                                <span class="font-label text-label-sm">Tempo</span>
                            </span>
                        @endif
                    </td>

                    <td class="px-4 py-4 text-center whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                        {{ (int) ($history->print_count ?? 0) }}x
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('sales.show', $history->id) }}"
                                class="w-8 h-8 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-primary hover:border-primary inline-flex items-center justify-center transition-colors"
                                title="Lihat detail transaksi">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>

                            <a href="{{ route('sales.print', ['id' => $history->id, 'auto_print' => 1]) }}" target="_blank" rel="noopener"
                                class="w-8 h-8 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-primary hover:border-primary inline-flex items-center justify-center transition-colors"
                                title="Cetak nota">
                                <span class="material-symbols-outlined text-[18px]">print</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center font-body text-body-md font-normal text-on-surface-variant">
                        Tidak ada transaksi pada periode yang dipilih.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <footer class="px-4 py-3 border-t border-outline-variant bg-surface-container-low flex flex-wrap items-center justify-between gap-4">
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
            Menampilkan {{ $salesHistory->firstItem() ?? 0 }} sampai {{ $salesHistory->lastItem() ?? 0 }} dari {{ $salesHistory->total() }} transaksi
        </p>
        {{ $salesHistory->links() }}
    </footer>
</section>
@endsection
