@extends('layouts.app')

@section('title', 'Laporan Profitabilitas & Margin | Toko Bangunan 39')

@section('content')
@php
    $activeQuery = request()->query();
    $selectedKategori = request('kategori_pelanggan', $kategoriPelanggan ?? 'all');
    $selectedMetode = request('metode_bayar', $metodeBayar ?? 'all');
    $sumOmset = 0;
    $sumModal = 0;
    $sumLaba = 0;
@endphp

<div class="flex flex-col gap-md w-full max-w-[1440px] mx-auto flex-1">
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
        <div>
            <h1 class="font-headline text-headline-lg text-on-surface">Laporan Profitabilitas &amp; Margin</h1>
            <p class="font-body text-body-sm text-on-surface-variant mt-0.5 text-pretty">Analisis historis read-only dari penjualan, modal, laba kotor, dan margin.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('reports.export_excel', $activeQuery) }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded bg-primary text-on-primary hover:bg-secondary transition-colors">
                <span class="material-symbols-outlined text-[18px] text-primary-container" aria-hidden="true">table_view</span>
                <span class="font-label text-label-md whitespace-nowrap">Ekspor Excel</span>
            </a>
        </div>
    </section>

    @if (! ($databaseReady ?? true))
        <div class="bg-error-container border border-error/25 text-on-error-container rounded-md px-4 py-2.5 flex items-start gap-2 font-body text-body-sm">
            <span class="material-symbols-outlined text-lg mt-0.5">warning</span>
            <div>
                <p class="font-label text-label-md">Tabel transaksi belum lengkap.</p>
                <p class="font-body text-body-sm opacity-90 mt-0.5">Pastikan modul penjualan, detail penjualan, dan master barang sudah dimigrasikan dengan benar.</p>
            </div>
        </div>
    @endif

    <section aria-label="Filter Laporan Keuangan" class="bg-surface-container-lowest border border-outline-variant rounded-md p-md">
        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-md items-end">
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="start_date" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Mulai</label>
                <input id="start_date" name="start_date" value="{{ request('start_date', $startDate ?? $defaultStartDate) }}" type="date"
                    class="w-full h-10 rounded bg-surface-container-low border border-outline-variant px-3 font-body text-body-sm text-on-surface tabular-nums focus:bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="end_date" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Selesai</label>
                <input id="end_date" name="end_date" value="{{ request('end_date', $endDate ?? $defaultEndDate) }}" type="date"
                    class="w-full h-10 rounded bg-surface-container-low border border-outline-variant px-3 font-body text-body-sm text-on-surface tabular-nums focus:bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="kategori_pelanggan" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Kategori Pelanggan</label>
                <select id="kategori_pelanggan" name="kategori_pelanggan"
                    class="w-full h-10 rounded bg-surface-container-low border border-outline-variant pl-3 pr-8 font-body text-body-sm text-on-surface focus:bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="all" @selected($selectedKategori === 'all')>Semua Kategori</option>
                    <option value="user" @selected(strtolower($selectedKategori) === 'user')>User</option>
                    <option value="toko" @selected(strtolower($selectedKategori) === 'toko')>Toko</option>
                    <option value="sales" @selected(strtolower($selectedKategori) === 'sales')>Sales</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="metode_bayar" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Metode Bayar</label>
                <select id="metode_bayar" name="metode_bayar"
                    class="w-full h-10 rounded bg-surface-container-low border border-outline-variant pl-3 pr-8 font-body text-body-sm text-on-surface focus:bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="all" @selected($selectedMetode === 'all')>Semua Metode</option>
                    <option value="cash" @selected(strtolower($selectedMetode) === 'cash')>Cash</option>
                    <option value="tempo" @selected(strtolower($selectedMetode) === 'tempo')>Tempo</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5 min-w-0">
                <label for="per_page" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Jumlah Data</label>
                <select id="per_page" name="per_page" onchange="this.form.submit()"
                    class="w-full h-10 rounded bg-surface-container-low border border-outline-variant pl-3 pr-8 font-body text-body-sm text-on-surface focus:bg-surface-container-lowest focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="20" @selected((int) ($per_page ?? 20) === 20)>20 data</option>
                    <option value="50" @selected((int) ($per_page ?? 20) === 50)>50 data</option>
                    <option value="100" @selected((int) ($per_page ?? 20) === 100)>100 data</option>
                </select>
            </div>
            <button type="submit" class="w-full h-10 inline-flex items-center justify-center gap-1.5 rounded bg-primary px-4 text-on-primary hover:bg-secondary transition-colors">
                <span class="material-symbols-outlined text-[18px] text-primary-container" aria-hidden="true">filter_alt</span>
                <span class="font-label text-label-md">Terapkan</span>
            </button>
        </form>
    </section>

    <section aria-label="Ringkasan Profitabilitas" class="grid grid-cols-1 md:grid-cols-3 gap-md items-stretch">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-md h-full flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Total Omset</p>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">Rp {{ number_format((float) ($totalOmset ?? 0), 0, ',', '.') }}</p>
            </div>
            <span class="w-10 h-10 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">payments</span>
            </span>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-md h-full flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Total Laba Kotor</p>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums mt-1">Rp {{ number_format((float) ($totalLabaKotor ?? 0), 0, ',', '.') }}</p>
            </div>
            <span class="w-10 h-10 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
            </span>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-md h-full flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Average Margin %</p>
                <p class="font-headline text-headline-lg text-secondary tabular-nums mt-1">{{ number_format((float) ($averageMarginPercent ?? 0), 2, ',', '.') }}%</p>
            </div>
            <span class="w-10 h-10 rounded bg-secondary-container text-secondary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">percent</span>
            </span>
        </div>
    </section>

    <!-- <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
        <div class="bg-surface-container-lowest border border-outline-variant p-sm rounded-md shadow-sm flex items-center gap-3">
            <div class="w-8 h-8 bg-emerald-50 text-emerald-700 rounded-sm flex items-center justify-center shrink-0 border border-emerald-100">
                <span class="material-symbols-outlined text-md">check_circle</span>
            </div>
            <div>
                <p class="text-on-surface-variant font-bold text-[10px] uppercase tracking-wider">Total Lunas (CASH)</p>
                <h4 class="text-md font-bold text-emerald-700">Rp {{ number_format((float) ($totalLunas ?? 0), 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant p-sm rounded-md shadow-sm flex items-center gap-3">
            <div class="w-8 h-8 bg-amber-50 text-amber-700 rounded-sm flex items-center justify-center shrink-0 border border-amber-100">
                <span class="material-symbols-outlined text-md">pending_actions</span>
            </div>
            <div>
                <p class="text-on-surface-variant font-bold text-[10px] uppercase tracking-wider">Total Hutang (TEMPO)</p>
                <h4 class="text-md font-bold text-amber-700">Rp {{ number_format((float) ($totalHutang ?? 0), 0, ',', '.') }}</h4>
            </div>
        </div>
    </div> -->

    <section aria-label="Detail Profitabilitas Nota" class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
        <header class="p-md border-b border-outline-variant bg-surface-container-low/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
            <div>
                <h2 class="font-headline text-title-md text-on-surface">Detail Profitabilitas Nota</h2>
                <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Semua angka diambil dari histori transaksi secara otomatis (Audit-Mode).</p>
            </div>
            <span id="row-count-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-secondary-container text-secondary self-start sm:self-auto">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">receipt_long</span>
                <span class="font-label text-label-sm tabular-nums">{{ $transactions->count() }} Nota</span>
            </span>
        </header>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse" id="reportTable">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface-container-low">
                        <th scope="col" class="px-1.5 py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No</th>
                        <th scope="col" class="px-1.5 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No. Invoice</th>
                        <th scope="col" class="px-1.5 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Tanggal</th>
                        <th scope="col" class="px-1.5 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Pelanggan</th>
                        <th scope="col" class="px-1.5 py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Segmen</th>
                        <th scope="col" class="px-1.5 py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Sales</th>
                        <th scope="col" class="px-1.5 py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Metode &amp; Status</th>
                        <th scope="col" class="px-1.5 py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Total Penjualan</th>
                        <th scope="col" class="px-1.5 py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Total Modal Jual</th>
                        <th scope="col" class="px-1.5 py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Laba Keuntungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant" id="finance-table-body">
                    @forelse($transactions as $key => $item)
                        @php
                            $rowOmset = (float) ($item->total_penjualan ?? 0);
                            $rowModal = (float) ($item->total_modal ?? 0);
                            $rowLaba = (float) ($item->laba_kotor ?? 0);
                            $rowMargin = $rowOmset > 0 ? ($rowLaba / $rowOmset) * 100 : 0;
                            $sumOmset += $rowOmset;
                            $sumModal += $rowModal;
                            $sumLaba += $rowLaba;
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-1.5 py-3.5 text-center whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">{{ ($transactions->firstItem() ?? 1) + $loop->index }}</td>
                            <td class="px-1.5 py-3.5 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">{{ $item->no_invoice }}</td>
                            <td class="px-1.5 py-3.5 whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">{{ \Carbon\Carbon::parse($item->tgl_transaksi)->format('d M Y H:i') }}</td>
                            <td class="px-1.5 py-3.5 whitespace-nowrap font-body text-body-md font-normal text-on-surface">{{ $item->nama_pelanggan }}</td>
                            <td class="px-1.5 py-3.5 text-center whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-secondary-container text-secondary">
                                    <span class="font-label text-label-sm uppercase tracking-wider">{{ $item->tipe_pelanggan }}</span>
                                </span>
                            </td>
                            <td class="px-1.5 py-3.5 whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                                @if(!empty($item->sales_id) || ($item->nama_sales ?? '-') !== '-')
                                    <span class="font-label text-label-md text-secondary">#{{ $item->sales_id ?? '-' }}</span>
                                    <span class="block font-body text-body-sm text-on-surface-variant">{{ $item->nama_sales ?? '-' }}</span>
                                @else
                                    <span class="font-body text-body-sm text-on-surface-variant">-</span>
                                @endif
                            </td>
                            <td class="px-1.5 py-3.5 text-center whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md {{ $item->metode_bayar === 'CASH' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                    <span class="font-label text-label-sm uppercase tracking-wider">{{ $item->metode_bayar }}</span>
                                </span>

                                @if($item->metode_bayar === 'CASH' || (int)($item->sisa_piutang ?? 0) === 0)
                                    <span class="block font-label text-label-sm text-success mt-1 uppercase tracking-wider">Lunas</span>
                                @else
                                    <span class="block font-label text-label-sm text-error mt-1 uppercase tracking-wider">Utang</span>
                                    <span class="block font-mono text-mono-sm text-on-surface-variant mt-0.5">Bal: Rp {{ number_format((float)$item->sisa_piutang, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-1.5 py-3.5 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format($rowOmset, 0, ',', '.') }}</td>
                            <td class="px-1.5 py-3.5 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format($rowModal, 0, ',', '.') }}</td>
                            <td class="px-1.5 py-3.5 text-right whitespace-nowrap font-body text-body-md font-normal text-on-surface">
                                <span class="font-headline text-label-lg {{ $rowLaba >= 0 ? 'text-secondary' : 'text-error' }}">Rp {{ number_format($rowLaba, 0, ',', '.') }}</span>
                                <span class="block font-body text-body-sm text-on-surface-variant font-mono mt-0.5">{{ number_format($rowMargin, 2, ',', '.') }}% Margin</span>
                            </td>
                        </tr>
                    @empty
                        <tr id="finance-empty-row">
                            <td colspan="10" class="px-md py-12 text-center font-body text-body-md font-normal text-on-surface">
                                <div class="flex flex-col items-center gap-1.5">
                                    <span class="material-symbols-outlined text-4xl text-on-surface-variant">analytics</span>
                                    <p class="font-body text-body-sm text-on-surface-variant">Tidak ada data transaksi yang sesuai dengan filter laporan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-outline-variant bg-surface-container-low">
                        <td colspan="7" class="pl-md pr-1.5 py-3.5 font-body text-body-md font-normal text-on-surface">Total Halaman Ini</td>
                        <td id="total-sales-cell" class="px-1.5 py-3.5 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format($sumOmset, 0, ',', '.') }}</td>
                        <td id="total-cost-cell" class="px-1.5 py-3.5 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format($sumModal, 0, ',', '.') }}</td>
                        <td id="total-profit-cell" class="pl-1.5 pr-md py-3.5 text-right whitespace-nowrap font-mono text-mono-sm font-medium tabular-nums">Rp {{ number_format($sumLaba, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-1">
            <p class="text-slate-600">
                Menampilkan {{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }} dari {{$transactions->total() }} transaksi
            </p>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    let activeReceivableData = null;
    const managementModal = document.getElementById('management-modal');
    const paymentForm = document.getElementById('receivable-payment-form');
    const confirmPaymentModal = document.getElementById('confirm-payment-modal');
    const executePaymentSubmit = document.getElementById('execute-payment-submit');

    function rupiah(value) {
        const numericValue = Number(value || 0);
        return 'Rp ' + numericValue.toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function openReceivableModal(id) {
        if (!managementModal) return;
        managementModal.classList.remove('hidden');
        managementModal.classList.add('flex');
        document.getElementById('modal-invoice-title').textContent = 'Memuat data nota...';
        document.getElementById('modal-remaining-balance').textContent = 'Rp 0';
        document.getElementById('modal-due-date').textContent = '-';
        document.getElementById('payment-history-body').innerHTML = '<tr><td class="px-3 py-8 text-center opacity-60 font-body text-body-md font-normal text-on-surface-variant" colspan="4">Memuat riwayat pembayaran...</td></tr>';
        document.getElementById('payment-penjualan-id').value = id;
        document.getElementById('new-payment-amount').value = '';

        fetch('/receivables/' + id, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil detail piutang.');
                }
                return response.json();
            })
            .then(data => {
                activeReceivableData = data;
                document.getElementById('modal-invoice-title').textContent = data.no_invoice + ' - ' + data.nama_pelanggan;
                document.getElementById('modal-remaining-balance').textContent = data.sisa_piutang_label;
                document.getElementById('modal-due-date').textContent = data.jatuh_tempo_label || '-';
                document.getElementById('payment-penjualan-id').value = data.id;
                
                const balanceCard = document.getElementById('modal-balance-card');
                if (balanceCard) {
                    balanceCard.classList.remove('bg-error/90', 'bg-emerald-600');
                    balanceCard.classList.add(Number(data.sisa_piutang) <= 0 ? 'bg-emerald-600' : 'bg-error/90');
                }

                const body = document.getElementById('payment-history-body');
                if (!data.payments || data.payments.length === 0) {
                    body.innerHTML = '<tr><td class="px-3 py-8 text-center opacity-60 font-body text-body-md font-normal text-on-surface-variant" colspan="4">Belum ada cicilan masuk.</td></tr>';
                    return;
                }

                body.innerHTML = data.payments.map((payment, index) => `
                    <tr class="hover:bg-surface-container-low/40 transition-colors">
                        <td class="px-3 py-2 w-12 text-center font-body text-body-md font-normal text-on-surface-variant">${index + 1}</td>
                        <td class="px-3 py-2 font-body text-body-md font-normal text-on-surface">${escapeHtml(payment.tgl_bayar_label)}</td>
                        <td class="px-3 py-2 text-right font-body text-body-md font-normal text-on-surface">${escapeHtml(payment.nominal_label)}</td>
                        <td class="px-3 py-2 pl-4 font-body text-body-md font-normal text-on-surface-variant">${escapeHtml(payment.penerima_kasir)}</td>
                    </tr>
                `).join('');
            })
            .catch(error => {
                document.getElementById('payment-history-body').innerHTML = '<tr><td class="px-3 py-8 text-center font-body text-body-md font-normal text-on-surface" colspan="4">' + escapeHtml(error.message) + '</td></tr>';
            });
    }

    function closeReceivableModal() {
        if (!managementModal) return;
        managementModal.classList.add('hidden');
        managementModal.classList.remove('flex');
    }

    function showPaymentConfirmModal(message) {
        if (!confirmPaymentModal) return;
        document.getElementById('confirm-payment-text').textContent = message;
        confirmPaymentModal.classList.remove('hidden');
        confirmPaymentModal.classList.add('flex');
    }

    function hidePaymentConfirmModal() {
        if (!confirmPaymentModal) return;
        confirmPaymentModal.classList.add('hidden');
        confirmPaymentModal.classList.remove('flex');
    }

    if (paymentForm) {
        paymentForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const amount = Number(document.getElementById('new-payment-amount').value || 0);
            const remaining = Number(activeReceivableData ? activeReceivableData.sisa_piutang : 0);

            if (!activeReceivableData) {
                alert('Data nota belum selesai dimuat.');
                return;
            }

            if (amount <= 0) {
                alert('Silakan masukkan nominal pembayaran yang valid.');
                return;
            }

            if (amount > remaining) {
                alert('Nominal pembayaran melebihi sisa piutang.');
                return;
            }

            showPaymentConfirmModal('Apakah Anda yakin nominal setoran cicilan sebesar ' + rupiah(amount) + ' sudah dihitung benar secara fisik di laci kassa?');
        });
    }

    if (executePaymentSubmit) {
        executePaymentSubmit.addEventListener('click', function() {
            hidePaymentConfirmModal();
            paymentForm.submit();
        });
    }
</script>
@endpush