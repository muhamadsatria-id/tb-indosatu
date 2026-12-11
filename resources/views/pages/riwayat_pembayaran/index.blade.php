@extends('layouts.app')

@section('title', 'Riwayat Pembayaran | Toko Bangunan 39')

@section('content')
<div class="flex flex-col gap-6">
    <div>
        <h1 class="font-headline text-headline-lg text-on-surface tracking-tight">Riwayat Pembayaran</h1>
        <p class="font-body text-body-md text-on-surface-variant mt-1">Semua pembayaran piutang lintas invoice dalam satu tabel.</p>
    </div>

    <section aria-label="Ringkasan pembayaran" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Total Pembayaran</p>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">{{ number_format($totalPembayaran, 0, ',', '.') }} Transaksi</p>
            </div>
            <div class="w-11 h-11 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-4 flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Total Nominal</p>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
            </div>
            <div class="w-11 h-11 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">payments</span>
            </div>
        </div>
    </section>

    <section aria-label="Tabel riwayat pembayaran" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <div class="p-4 border-b border-outline-variant">
            <form id="filter-form" method="GET" action="{{ route('riwayat-pembayaran.index') }}" class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-1">
                    <input type="date" id="tgl-dari" name="tgl_dari" value="{{ $tglDari }}" aria-label="Tanggal mulai"
                        class="rounded bg-surface-container-low border border-outline-variant text-on-surface font-body text-body-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                    <span class="font-body text-body-sm text-on-surface-variant px-0.5">-</span>
                    <input type="date" id="tgl-sampai" name="tgl_sampai" value="{{ $tglSampai }}" aria-label="Tanggal akhir"
                        class="rounded bg-surface-container-low border border-outline-variant text-on-surface font-body text-body-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">
                </div>

                <input type="text" name="nama_toko" value="{{ $namaToko }}" placeholder="Nama toko" aria-label="Nama toko"
                    class="flex-1 min-w-[160px] rounded bg-surface-container-low border border-outline-variant text-on-surface placeholder:text-on-surface-variant font-body text-body-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">

                <input type="text" name="no_invoice" value="{{ $noInvoice }}" placeholder="No. invoice" aria-label="No. invoice"
                    class="flex-1 min-w-[160px] rounded bg-surface-container-low border border-outline-variant text-on-surface placeholder:text-on-surface-variant font-body text-body-sm px-3 py-2 focus:border-primary focus:ring-1 focus:ring-primary">

                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center justify-center px-3.5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-secondary transition-colors">Terapkan</button>
                    <a href="{{ route('riwayat-pembayaran.index') }}" id="reset-filter-btn" class="inline-flex items-center justify-center px-3.5 py-2 rounded bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container-low transition-colors">Atur Ulang</a>
                </div>
            </form>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="pl-4 pr-2 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Tanggal Bayar</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Nama Toko</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No. Invoice</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Sales</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap text-right font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Nominal</th>
                        <th scope="col" class="pl-4 pr-6 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Diterima Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($payments as $payment)
                        @php $order = $payment->salesOrder; @endphp
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="pl-4 pr-2 py-3 font-mono text-mono-sm font-medium tabular-nums">{{ ($payments->currentPage() - 1) * $payments->perPage() + $loop->iteration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-body text-body-md font-normal text-on-surface">{{ optional($payment->tgl_bayar)->translatedFormat('d M Y') ?: '-' }}</td>
                            <td class="px-4 py-3 font-body text-body-md font-normal text-on-surface">{{ $order->nama_pelanggan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">
                                <a href="{{ route('receivables.index', ['search' => $order->no_invoice]) }}" class="hover:text-primary hover:underline">{{ $order->no_invoice }}</a>
                            </td>
                            <td class="px-4 py-3 font-body text-body-md font-normal text-on-surface-variant">{{ optional($order->sales)->nama_sales ?: '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format((int) $payment->nominal, 0, ',', '.') }}</td>
                            <td class="pl-4 pr-6 py-3 font-body text-body-md font-normal text-on-surface-variant">{{ $payment->penerima_kasir }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center font-body text-body-md font-normal text-on-surface-variant">Tidak ada pembayaran yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-outline-variant px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface-container-lowest">
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan {{ $payments->firstItem() ?? 0 }}-{{ $payments->lastItem() ?? 0 }} dari {{ $payments->total() }} pembayaran</p>
            {{ $payments->links() }}
        </div>
    </section>
</div>
@endsection
