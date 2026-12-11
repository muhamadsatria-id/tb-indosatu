@extends('layouts.app')

@section('title', 'Transaksi Baru | Toko Bangunan 39')

@section('content')
<div class="flex flex-col gap-lg w-full max-w-[1440px] mx-auto" id="pos-modal">
    <section class="flex flex-col gap-1">
        <a href="{{ route('sales.index') }}"
            class="inline-flex items-center gap-1.5 font-label text-label-md text-secondary hover:text-primary w-fit transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Riwayat Penjualan</span>
        </a>
        <h1 class="font-headline text-headline-lg text-on-surface">Create Transaksi Baru</h1>
        <p class="font-body text-body-md text-on-surface-variant mt-0.5 text-balance">
            Pilih produk dari katalog, lalu atur keranjang, tipe pelanggan, dan metode pembayaran pada halaman ini.
        </p>
    </section>

    <div class="flex flex-col gap-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
            <section aria-label="Katalog Produk"
                class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
                <header class="p-lg border-b border-outline-variant bg-surface-container-low flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
                    <h2 class="font-headline text-headline-md text-on-surface">Katalog Produk</h2>
                    <div class="relative w-full sm:w-64">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                        <label for="productCatalogSearch" class="sr-only">Cari produk di katalog</label>
                        <input id="productCatalogSearch" type="search" autocomplete="off" placeholder="Cari nama atau kode..."
                            class="w-full h-9 pl-9 pr-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>
                </header>

                <div class="w-full max-h-[380px] overflow-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 z-10">
                            <tr class="border-b border-outline-variant bg-surface-container-low">
                                <th scope="col" class="px-md py-3 min-w-[180px] font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Nama</th>
                                <th scope="col" class="px-md py-3 whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Satuan</th>
                                <th scope="col" class="px-md py-3 text-center whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Stok</th>
                                <th scope="col" class="px-md py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Harga</th>
                                <th scope="col" class="px-md py-3 text-right whitespace-nowrap font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="productCatalogRows" class="divide-y divide-outline-variant">
                            <tr>
                                <td colspan="5" class="px-md py-xl text-center font-body text-body-md font-normal text-on-surface-variant">Memuat katalog produk...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Node ringkasan tetap ada untuk JS, tetapi tidak ditampilkan. --}}
                <div id="selectedProductList" class="hidden"></div>
                <span id="selectedProductCount" class="hidden">0 Item</span>
                <span id="selectionGrandTotal" class="hidden">Rp 0</span>
            </section>

            <section aria-label="Pelanggan dan Pembayaran"
                class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
                <header class="px-lg py-3.5 border-b border-outline-variant bg-surface-container-low">
                    <h2 class="font-headline text-headline-md text-on-surface">Pelanggan &amp; Pembayaran</h2>
                </header>

                <form id="posForm" method="POST" action="{{ route('sales.store') }}" class="p-lg flex flex-col gap-md">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Tipe Pelanggan <span class="text-error">*</span></label>
                        <div class="flex p-1 bg-surface-container-high rounded gap-1" id="customer-type-toggle">
                            <input type="hidden" name="tipe_pelanggan" id="tipe_pelanggan_input" value="USER">
                            <button type="button" onclick="switchCustomerType('USER', this)"
                                class="flex-1 py-2 font-label text-label-md rounded transition-all bg-primary text-on-primary">USER</button>
                            <button type="button" onclick="switchCustomerType('TOKO', this)"
                                class="flex-1 py-2 font-label text-label-md rounded transition-all text-on-surface-variant hover:bg-surface-container-highest">TOKO</button>
                            <button type="button" onclick="switchCustomerType('SALES', this)"
                                class="flex-1 py-2 font-label text-label-md rounded transition-all text-on-surface-variant hover:bg-surface-container-highest">SALES</button>
                        </div>
                    </div>

                    <div id="field-user" class="flex flex-col gap-md">
                        <div class="flex flex-col gap-1.5">
                            <label for="nama_pelanggan_manual" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Nama Customer <span class="text-error">*</span></label>
                            <input name="nama_pelanggan_manual" id="nama_pelanggan_manual" type="text" placeholder="Masukkan nama pembeli..."
                                class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="alamat_pelanggan_manual" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Alamat</label>
                            <textarea name="alamat_pelanggan_manual" id="alamat_pelanggan_manual" rows="2" placeholder="Alamat pembeli untuk faktur / surat jalan..."
                                class="w-full px-3 py-2 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                        </div>
                    </div>

                    <div id="field-toko" class="hidden flex flex-col gap-md">
                        <div class="flex flex-col gap-1.5">
                            <label for="toko_search_input" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Cari / Pilih Toko <span class="text-error">*</span></label>
                            <div class="relative w-full dropdown-container-toko">
                                <input type="hidden" name="customer_id_toko" id="customer_id_toko_select">
                                <input type="text" id="toko_search_input" placeholder="Ketik atau pilih nama toko..." autocomplete="off"
                                    class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                                <div id="toko_dropdown_list" class="dropdown-list hidden custom-scrollbar"></div>
                            </div>
                        </div>
                    </div>

                    <div id="field-sales" class="hidden flex flex-col gap-md">
                        <div class="flex flex-col gap-1.5">
                            <label for="sales_toko_search_input" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Cari / Pilih Target Toko <span class="text-error">*</span></label>
                            <div class="relative w-full dropdown-container-sales-toko">
                                <input type="hidden" name="customer_id_sales" id="customer_id_sales_select">
                                <input type="text" id="sales_toko_search_input" placeholder="Ketik atau pilih target toko..." autocomplete="off"
                                    class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                                <div id="sales_toko_dropdown_list" class="dropdown-list hidden custom-scrollbar"></div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="salesperson_search_input" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Sales Person <span class="text-error">*</span></label>
                            <div class="relative w-full dropdown-container-salesperson">
                                <input type="hidden" name="sales_id" id="sales_id_select">
                                <input type="text" id="salesperson_search_input" placeholder="Ketik atau pilih sales..." autocomplete="off"
                                    class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                                <div id="salesperson_dropdown_list" class="dropdown-list hidden custom-scrollbar"></div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-outline-variant">

                    <div class="flex flex-col gap-1.5">
                        <label for="tgl_transaksi" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Transaksi</label>
                        <input name="tgl_transaksi" id="tgl_transaksi" type="date" value="{{ old('tgl_transaksi', now()->format('Y-m-d')) }}"
                            class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Metode Pembayaran <span class="text-error">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="hidden" name="metode_bayar" id="metode_bayar_input" value="CASH">
                            <button type="button" id="pay-cash" onclick="switchPayMethod('CASH')"
                                class="py-2.5 rounded border-2 border-primary bg-primary-container/20 text-primary font-label text-label-md">CASH</button>
                            <button type="button" id="pay-tempo" onclick="switchPayMethod('TEMPO')"
                                class="py-2.5 rounded border border-outline-variant text-on-surface-variant font-label text-label-md">TEMPO</button>
                        </div>
                    </div>

                    <div id="due-date-container" class="hidden flex flex-col gap-1.5">
                        <label for="jatuh_tempo_input" class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Jatuh Tempo <span class="text-error">*</span></label>
                        <input name="jatuh_tempo" id="jatuh_tempo_input" type="date"
                            class="w-full h-10 px-3 rounded bg-surface-container-lowest border border-outline-variant font-body text-body-sm text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <label id="save-master-price-wrapper" class="hidden items-start gap-2 rounded border border-outline-variant bg-surface-container-low p-md">
                        <input type="checkbox" name="save_price_to_master" id="save_price_to_master" value="1"
                            class="mt-0.5 rounded text-primary focus:ring-primary" disabled>
                        <span class="font-body text-body-sm text-on-surface-variant">
                            Simpan harga manual ke Master Harga untuk target ini.
                            <span id="save-master-price-help" class="block font-body text-body-sm">Aktif untuk kategori TOKO atau SALES setelah target dipilih.</span>
                        </span>
                    </label>

                </form>

                <footer class="px-lg py-3.5 border-t border-outline-variant bg-surface-container-low flex items-center justify-end gap-2">
                    <a href="{{ route('sales.index') }}"
                        class="inline-flex items-center justify-center px-3.5 py-2 rounded bg-surface-container-lowest border border-outline-variant text-on-surface font-label text-label-md hover:bg-surface-container">Batal</a>
                    <button type="submit" form="posForm" id="submitPosBtn"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-secondary">
                        <span class="material-symbols-outlined text-[18px] text-primary-container" aria-hidden="true">save</span>
                        <span>Simpan</span>
                    </button>
                </footer>
            </section>
        </div>

        <section aria-label="Keranjang Belanja"
            class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
            <header class="px-lg py-3.5 border-b border-outline-variant bg-surface-container-low flex items-center justify-between gap-2">
                <h2 class="font-headline text-headline-md text-on-surface">Keranjang Belanja</h2>
                <span id="cart-item-badge" class="inline-flex items-center px-2 py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-sm tabular-nums">0 Item</span>
            </header>

            <div class="px-lg">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant">
                            <th scope="col" class="px-1.5 py-3 w-10 text-center font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">No</th>
                            <th scope="col" class="px-1.5 py-3 font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Nama Barang</th>
                            <th scope="col" class="px-1.5 py-3 text-center min-w-[168px] font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Qty</th>
                            <th scope="col" class="px-1.5 py-3 text-center font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Satuan</th>
                            <th scope="col" class="px-1.5 py-3 text-right font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Harga Jual</th>
                            <th scope="col" class="px-1.5 py-3 text-right font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Subtotal</th>
                            <th scope="col" class="px-1.5 py-3 text-center font-label text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cart-rows" class="divide-y divide-outline-variant"></tbody>
                </table>
            </div>

            <footer class="px-lg py-3 border-t border-outline-variant bg-surface-container-low flex items-center justify-between gap-2">
                <span class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Grand Total</span>
                <span id="grand-total" class="font-headline text-headline-md text-primary tabular-nums whitespace-nowrap">Rp 0</span>
            </footer>
        </section>
    </div>
</div>
@endsection

{{-- Modal dirender di stack di luar <main> agar backdrop menutupi sidebar & topbar. --}}
@push('modals')
<div id="confirmSubmitModal" class="sales-confirm-backdrop" hidden>
    <div class="sales-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="sales-confirm-title" aria-describedby="confirmSummaryText">
        <div class="sales-confirm-header">
            <span class="material-symbols-outlined sales-confirm-icon" aria-hidden="true">fact_check</span>
            <div class="sales-confirm-heading-copy">
                <h3 id="sales-confirm-title" class="sales-confirm-title">Konfirmasi Simpan Transaksi</h3>
                <p class="sales-confirm-subtitle">Periksa detail transaksi sebelum menyimpan.</p>
            </div>
        </div>
        <div class="sales-confirm-body">
            <p id="confirmSummaryText" class="sales-confirm-summary"></p>
        </div>
        <div class="sales-confirm-footer">
            <button type="button" onclick="hideConfirmSubmitModal()"
                class="sales-confirm-button sales-confirm-button--secondary">Periksa Lagi</button>
            <button type="button" id="executeSubmitBtn"
                class="sales-confirm-button sales-confirm-button--primary">Ya, Simpan Transaksi</button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
@include('pages.sales.partials.pos-script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        searchProducts('');

        const count = document.getElementById('selectedProductCount');
        const badge = document.getElementById('cart-item-badge');
        if (count && badge && 'MutationObserver' in window) {
            const sync = function () {
                badge.textContent = count.textContent;
            };
            sync();
            new MutationObserver(sync).observe(count, { childList: true, characterData: true, subtree: true });
        }
    });
</script>
@endpush
