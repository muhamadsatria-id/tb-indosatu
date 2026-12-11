<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Faktur {{ $sale->no_invoice }}</title>
    <style>
        /* =========================
           DOT MATRIX PRINT FIX (EPSON LQ-310)
        ========================= */
        @page {
            size: 210mm 180mm; /* UKURAN KERTAS CUSTOM DOT MATRIX */
            margin: 5mm;       /* MARGIN KECIL AGAR PAS */
        }

        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
        }

        body {
            font-size: 14px; /* FONT DASAR DIPERBESAR */
            line-height: 1.4;
        }

        /* =========================
           MULTI-COPY SUPPORT
        ========================= */
        .page {
            position: relative;
            width: 100%;
            page-break-inside: avoid;
        }

        .page-break {
            page-break-after: always;
        }

        /* =========================
           HEADER
        ========================= */
        .header-container {
            width: 100%;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
            display: table;
        }

        .company-info {
            display: table-cell;
            width: 60%;
            vertical-align: middle;
        }

        .company-info h1 {
            font-size: 22px; /* DIPERBESAR */
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }

        .company-info p {
            margin: 0;
            line-height: 1.4;
            font-size: 14px; /* DIPERBESAR */
            color: #000;
        }

        .title-box {
            display: table-cell;
            width: 40%;
            text-align: right;
            vertical-align: middle;
        }

        .title-box h2 {
            margin: 0 0 5px 0;
            font-size: 18px; /* DIPERBESAR */
            font-weight: bold;
            text-transform: uppercase;
        }

        .title-box .doc-number {
            display: inline-block;
            font-size: 15px; /* DIPERBESAR */
            font-weight: bold;
            border: 1.5px solid #000;
            padding: 4px 10px;
        }

        .header-logo {
            width: 92px;
            height: auto;
            display: inline-block;
            object-fit: contain;
        }

        .subheader-container {
            width: 100%;
            margin-bottom: 12px;
            display: table;
        }

        .subheader-title {
            display: table-cell;
            width: 55%;
            vertical-align: top;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .subheader-meta {
            display: table-cell;
            width: 45%;
            vertical-align: top;
        }

        .subheader-meta .meta-row {
            display: table;
            width: 100%;
            margin-bottom: 3px;
            font-size: 13px;
        }

        .subheader-meta .meta-label {
            display: table-cell;
            width: 92px;
            font-weight: normal;
        }

        .subheader-meta .meta-sep {
            display: table-cell;
            width: 14px;
            text-align: center;
        }

        .subheader-meta .meta-value {
            display: table-cell;
            font-weight: bold;
        }

        .customer-info {
            width: 100%;
            margin-bottom: 15px;
        }

        .customer-info .info-row {
            margin-bottom: 4px;
            display: table;
            width: 100%;
        }

        .customer-info .info-label {
            display: table-cell;
            width: 140px;
            font-size: 13px;
        }

        .customer-info .info-separator {
            display: table-cell;
            width: 15px;
            text-align: center;
            font-size: 13px;
        }

        .customer-info .info-value {
            display: table-cell;
            font-weight: bold;
            font-size: 13px;
        }

        .currency-wrap {
            display: inline-flex;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
        }

        .currency-rp { flex: 0 0 auto; }
        .currency-val { flex: 1 1 auto; text-align: right; }

        .sign-table-2col td { width: 50%; }
        .sign-hormat { min-height: 18px; font-weight: normal; }
        .sign-role { margin-top: 2px; }

        /* =========================
           INFO SECTION
        ========================= */
        .info-container {
            width: 100%;
            margin-bottom: 15px;
            display: table;
            table-layout: fixed;
        }

        .info-group {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .info-group + .info-group {
            padding-left: 20px;
        }

        .info-heading {
            font-size: 13px; /* DIPERBESAR */
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .info-row {
            margin-bottom: 4px;
            display: table;
            width: 100%;
        }

        .info-label {
            display: table-cell;
            width: 90px;
            font-size: 13px; /* DIPERBESAR */
        }

        .info-separator {
            display: table-cell;
            width: 15px;
            text-align: center;
            font-size: 13px;
        }

        .info-value {
            display: table-cell;
            font-weight: bold;
            font-size: 13px; /* DIPERBESAR */
        }

        /* =========================
           CONTENT TABLE
        ========================= */
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .content-table thead {
            display: table-header-group;
        }

        .content-table thead th {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px; /* DIPERBESAR */
            padding: 8px;
            border: 1px solid #000;
        }

        .content-table td {
            font-size: 13px; /* DIPERBESAR */
            vertical-align: middle;
            padding: 8px;
            border: 1px solid #000;
        }

        .content-table tr {
            page-break-inside: avoid;
        }

        .right { text-align: right; }
        .center { text-align: center; }
        .left { text-align: left; }

        .total-row td {
            font-weight: bold;
            font-size: 14px; /* DIPERBESAR */
            background: #f0f0f0; /* HIGHLIGHT TOTAL */
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        /* =========================
           NOTES BOX
        ========================= */
        .notes-box {
            width: 100%;
            border: 1px solid #000;
            padding: 10px 14px;
            margin-bottom: 15px;
        }

        .notes-box .notes-label {
            font-weight: bold;
            font-size: 13px; /* DIPERBESAR */
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .notes-box p {
            margin: 4px 0;
            font-size: 13px; /* DIPERBESAR */
        }

        .notes-box .refund-note {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #000;
        }

        /* =========================
           SIGNATURES
        ========================= */
        .sign-section {
            width: 100%;
            margin-top: 15px;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sign-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 13px; /* DIPERBESAR */
        }

        .space {
            height: 60px; /* SPACE UNTUK TTD */
        }

        .line {
            margin: 0 auto;
            padding-top: 5px;
            width: 85%;
            font-size: 13px;
            font-weight: bold;
        }

        /* =========================
           ACTION BUTTON
        ========================= */
        .action {
            position: fixed;
            top: 15px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
        }

        .action button {
            background: #000;
            color: #fff;
            border: 0;
            border-radius: 4px;
            padding: 10px 20px;
            font-weight: bold;
            cursor: pointer;
        }

        @media print {
            .action { display: none; }
            body { background: #fff; padding: 0; overflow: visible; }
        }
    </style>
</head>

<body>
    <div class="action">
        <button type="button" id="btn-print-invoice-direct">Cetak Langsung ke Printer</button>
    </div>

    @php
    $labels = ['', '', ''];
    $maxCopies = max(1, (int) ($copies ?? 3));
    $customerAddress = $sale->alamat_pelanggan
    ?: $sale->customer?->alamat_lengkap
    ?: '-';
    $salesOrDriver = $sale->sales?->nama_sales ?: '-';
    $netTotal = max(0, (int) $sale->total_belanja - (int) ($sale->refund_total ?? 0));
    $tanggalIndo = optional($sale->tgl_transaksi)->locale('id')->translatedFormat('j F Y') ?: '-';
    @endphp

    @for($copy = 0; $copy < $maxCopies; $copy++) 
    <div class="page {{ $copy < $maxCopies - 1 ? 'page-break' : '' }}">

        @if(isset($type) && $type === 'khusus')
        <!-- HEADER KHUSUS (TIDAK DIUBAH) -->
        <div class="header-container">
            <div class="company-info">
                <h1>39</h1>
            </div>
            <div class="title-box">
                <h2 style="text-transform: none;">faktur / surat jalan</h2>
                <div class="doc-number" style="text-transform: none;">no: {{ $sale->no_invoice }}</div>
            </div>
        </div>
        @else
        <!-- HEADER FAKTUR UMUM -->
        <div class="header-container">
            <div class="company-info">
                <h1>TOKO BANGUNAN INDOSATU CIBOLANG</h1>
                <p>Alamat : Jl. Raya cibolang cisaat kab. Sukabumi</p>
                <p>No tlp : 0857-2290-9552</p>
            </div>
            <div class="title-box">
                <img src="{{ asset('logo.png') }}" alt="Logo Toko Bangunan Indosatu" class="header-logo">
            </div>
        </div>

        <!-- SUB-HEADER & META FAKTUR -->
        <div class="subheader-container">
            <div class="subheader-title">FAKTUR PENJUALAN</div>
            <div class="subheader-meta">
                <div class="meta-row"><span class="meta-label">NO FAKTUR</span><span class="meta-sep">:</span><span class="meta-value">{{ $sale->no_invoice }}</span></div>
                <div class="meta-row"><span class="meta-label">TANGGAL</span><span class="meta-sep">:</span><span class="meta-value">{{ $tanggalIndo }}</span></div>
            </div>
        </div>
        @endif

        @if(isset($type) && $type === 'khusus')
        <!-- INFO PELANGGAN & TRANSAKSI (KHUSUS, TIDAK DIUBAH) -->
        <div class="info-container">
            <div class="info-group">
                <div class="info-heading">Data Pelanggan</div>
                <div class="info-row">
                    <span class="info-label">Pembeli</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $sale->nama_pelanggan ?: '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $customerAddress }}</span>
                </div>
            </div>
            <div class="info-group">
                <div class="info-heading">Data Transaksi</div>
                <div class="info-row">
                    <span class="info-label">Sales</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ $salesOrDriver }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal</span>
                    <span class="info-separator">:</span>
                    <span class="info-value">{{ optional($sale->tgl_transaksi)->format('d-m-Y') ?: '-' }}</span>
                </div>
            </div>
        </div>
        @else
        <!-- INFO PELANGGAN (FAKTUR UMUM) -->
        <div class="customer-info">
            <div class="info-row">
                <span class="info-label">NAMA PELANGGAN</span>
                <span class="info-separator">:</span>
                <span class="info-value">{{ $sale->nama_pelanggan ?: '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">ALAMAT</span>
                <span class="info-separator">:</span>
                <span class="info-value">{{ $customerAddress }}</span>
            </div>
        </div>
        @endif

        @if(isset($type) && $type === 'khusus')
        <!-- TABEL BARANG (KHUSUS, TIDAK DIUBAH) -->
        <table class="content-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 40%" class="left font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Nama Barang</th>
                    <th style="width: 9%">Qty</th>
                    <th style="width: 12%">Satuan</th>
                    <th style="width: 16%" class="right font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Harga</th>
                    <th style="width: 18%" class="right font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->details as $i => $detail)
                <tr>
                    <td class="center font-body text-body-md font-normal text-on-surface">{{ $i + 1 }}</td>
                    <td>{{ $detail->product?->nama_barang ?? $detail->kode_barang }}</td>
                    <td class="center font-body text-body-md font-normal text-on-surface">{{ format_qty($detail->qty) }}</td>
                    <td class="center font-body text-body-md font-normal text-on-surface">{{ $detail->product?->satuan ?? 'Unit' }}</td>
                    <td class="right font-body text-body-md font-normal text-on-surface">Rp {{ number_format((int) $detail->harga_jual, 0, ',', '.') }}</td>
                    <td class="right font-body text-body-md font-normal text-on-surface">Rp {{ number_format((int) $detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="5" class="right font-body text-body-md font-normal text-on-surface">GRAND TOTAL</td>
                    <td class="right font-body text-body-md font-normal text-on-surface">Rp {{ number_format($netTotal, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- TANDA TANGAN (KHUSUS, TIDAK DIUBAH) -->
        <div class="sign-section">
            <table class="sign-table">
                <tr>
                    <td>
                        Diterima Oleh,
                        <div class="space"></div>
                        <div class="line">(________________________)</div>
                    </td>
                    <td>
                        Diserahkan Oleh,
                        <div class="space"></div>
                        <div class="line">(________________________)</div>
                    </td>
                    <td>
                        Disiapkan Oleh,
                        <div class="space"></div>
                        <div class="line">Kasir TB INDOSATU</div>
                    </td>
                </tr>
            </table>
        </div>
        @else
        <!-- TABEL BARANG (FAKTUR UMUM) -->
        <table class="content-table">
            <thead>
                <tr>
                    <th style="width: 5%">NO</th>
                    <th style="width: 40%" class="left">ITEM</th>
                    <th style="width: 9%">QTY</th>
                    <th style="width: 12%">SATUAN</th>
                    <th style="width: 16%" class="right">HARGA</th>
                    <th style="width: 18%" class="right">JUMLAH</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->details as $i => $detail)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $detail->product?->nama_barang ?? $detail->kode_barang }}</td>
                    <td class="center">{{ format_qty($detail->qty) }}</td>
                    <td class="center">{{ $detail->product?->satuan ?? 'Unit' }}</td>
                    <td class="right"><span class="currency-wrap"><span class="currency-rp">Rp</span><span class="currency-val">{{ number_format((int) $detail->harga_jual, 0, ',', '.') }}</span></span></td>
                    <td class="right"><span class="currency-wrap"><span class="currency-rp">Rp</span><span class="currency-val">{{ number_format((int) $detail->subtotal, 0, ',', '.') }}</span></span></td>
                </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="5" class="right">TOTAL</td>
                    <td class="right"><span class="currency-wrap"><span class="currency-rp">Rp</span><span class="currency-val">{{ number_format((int) $sale->total_belanja, 0, ',', '.') }}</span></span></td>
                </tr>
            </tbody>
        </table>

        <!-- CATATAN PEMBAYARAN -->
        <div class="notes-box">
            <div class="notes-label">Catatan Pembayaran</div>
            <p>Transfer dapat dilakukan ke rekening berikut:</p>
            <p>BCA: <strong>1234567890</strong> | BRI: <strong>0987654321</strong> | Atas nama <strong>NAMA LENGKAP</strong></p>

            @if(($sale->refund_total ?? 0) > 0)
            <p class="refund-note">
                * Nilai refund: <strong>Rp {{ number_format((int) $sale->refund_total, 0, ',', '.') }}</strong>
            </p>
            @endif
        </div>

        <!-- TANDA TANGAN (2 KOLOM) -->
        <div class="sign-section">
            <table class="sign-table sign-table-2col">
                <tr>
                    <td>
                        <div class="sign-hormat">HORMAT KAMI,</div>
                        <div class="sign-role">Yang Menyerahkan</div>
                        <div class="space"></div>
                        <div class="line">(_____________________)</div>
                    </td>
                    <td>
                        <div class="sign-hormat">&nbsp;</div>
                        <div class="sign-role">Yang Menerima</div>
                        <div class="space"></div>
                        <div class="line">(_____________________)</div>
                    </td>
                </tr>
            </table>
        </div>
        @endif
    </div>
    @endfor

    <script>
    (function () {
        'use strict';

        const button = document.getElementById('btn-print-invoice-direct');
        const url = @json(url('/sales/'.$sale->id.'/print-escp'.($type === 'khusus' ? '?type=khusus' : '')));
        let printing = false;

        function showStatus(message, ok) {
            let box = document.getElementById('tb39-print-status');
            if (!box) {
                box = document.createElement('div');
                box.id = 'tb39-print-status';
                box.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;max-width:420px;padding:12px 16px;border-radius:8px;font:600 13px/1.5 Arial,sans-serif;box-shadow:0 6px 20px rgba(0,0,0,.2);';
                document.body.appendChild(box);
            }
            box.textContent = message;
            box.style.background = ok ? '#ecfdf5' : '#fef2f2';
            box.style.color = ok ? '#065f46' : '#991b1b';
            box.style.border = '1px solid ' + (ok ? '#a3e635' : '#ba1a1a');
        }

        function printDirect() {
            if (printing) {
                return;
            }
            printing = true;
            if (button) {
                button.disabled = true;
                button.textContent = 'Mengirim ke printer...';
            }

            fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'fetch'
                }
            })
                .then(function (response) {
                    return response.json().catch(function () {
                        return {};
                    }).then(function (body) {
                        return { ok: response.ok, body: body };
                    });
                })
                .then(function (result) {
                    showStatus(
                        result.body.message || (result.ok ? 'Faktur berhasil dikirim ke printer.' : 'Gagal mencetak faktur.'),
                        result.ok && result.body.success !== false
                    );
                })
                .catch(function () {
                    showStatus('Tidak dapat menghubungi server cetak.', false);
                })
                .finally(function () {
                    printing = false;
                    if (button) {
                        button.disabled = false;
                        button.textContent = 'Cetak Langsung ke Printer';
                    }
                });
        }

        if (button) {
            button.addEventListener('click', printDirect);
        }

        @if($autoPrint ?? false)
        window.addEventListener('load', function () {
            window.setTimeout(printDirect, 300);
        });
        @endif
    })();
    </script>
</body>

</html>