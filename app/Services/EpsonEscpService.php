<?php

namespace App\Services;

class EpsonEscpService
{
    private const WIDTH = 79;

    /**
     * Membuat faktur teks 80 kolom untuk printer dot-matrix Epson LQ.
     * Hasil tidak mengandung form-feed atau perintah cut.
     */
    public function generateInvoice(array $sale, iterable $details): string
    {
        $out = [];

        // ================= HEADER (KOP TEPAT DI TENGAH KERTAS + LOGO KANAN) =================
        $tgl = !empty($sale['tgl_transaksi']) ? $this->formatTanggalIndo((string) $sale['tgl_transaksi']) : '-';
        // 3 band x 24 dot = tinggi 72 dot, lebar 96 dot (180x180 DPI)
        $logoBands = $this->buildLogoEscpBitImage('', 96, 72);

        // Baris 1: Nama Toko 12 CPI Elite (\x12\x1B\x4D) + Bold standar (\x1B\x45)
        // Lebar kertas penuh pada 12 CPI = 96 karakter (titik tengah di karakter 48 = kolom 66 condensed)
        $titleOn  = "\x12\x1B\x4D\x1B\x45\x1B\x33\x18";
        $titleOff = "\x0F\x1B\x50\x1B\x46";
        $fullTitle12 = $this->pad('TOKO BANGUNAN INDOSATU CIBOLANG', 96, ' ', STR_PAD_BOTH);
        $namaToko    = mb_substr($fullTitle12, 0, 70, 'UTF-8');
        $out[] = $titleOn . $namaToko . $titleOff . ($logoBands[0] ?? '');

        // Baris 2 & 3: Alamat & No Tlp Condensed normal (\x0F\x1B\x46) tepat di tengah 132 kolom (titik tengah kolom 66)
        $subKopLines = [
            'Alamat : Jl. Raya cibolang cisaat kab. Sukabumi',
            'No tlp : 0857-2290-9552',
        ];

        foreach ($subKopLines as $idx => $subText) {
            $fullCenteredSub = $this->pad($subText, 132, ' ', STR_PAD_BOTH);
            $centeredSub     = mb_substr($fullCenteredSub, 0, 96, 'UTF-8');
            $band = $logoBands[$idx + 1] ?? '';
            $out[] = $centeredSub . $band;
        }

        // Kembalikan line spacing rapat normal (\x1B\x30) dengan huruf ringan (\x0F\x1B\x46)
        $out[] = "\x0F\x1B\x46\x1B\x30";

        // ================= JUDUL & META FAKTUR =================
        $out[] = $this->pad('FAKTUR PENJUALAN', 70) . $this->pad('NO FAKTUR : ' . ($sale['no_invoice'] ?? '-'), 62, ' ', STR_PAD_LEFT);
        $out[] = $this->pad('', 70) . $this->pad('TANGGAL : ' . $tgl, 62, ' ', STR_PAD_LEFT);
        $out[] = str_repeat('_', 132);

        // ================= INFO PELANGGAN & PEMBAYARAN =================
        $pembeli    = strtoupper((string) ($sale['nama_pelanggan'] ?? '-'));
        $alamat     = strtoupper((string) ($sale['alamat_pelanggan'] ?? '-'));
        $pembayaran = !empty($sale['metode_bayar']) ? strtoupper((string) $sale['metode_bayar']) : 'CASH / TEMPO';

        $out[] = $this->pad('NAMA PELANGGAN : ' . $pembeli, 132);
        $out[] = $this->pad('ALAMAT         : ' . $alamat, 132);
        $out[] = $this->pad('PEMBAYARAN     : ' . $pembayaran, 132);
        $out[] = '';

        // ================= TABEL BARANG =================
        // Total lebar 132 karakter: NO (6), ITEM (64), QTY (10), SATUAN (12), HARGA (18), JUMLAH (22)
        $out[] = $this->pad(' NO', 6) .
                 $this->pad('ITEM', 64) .
                 $this->pad('QTY', 10, ' ', STR_PAD_BOTH) .
                 $this->pad('SATUAN', 12, ' ', STR_PAD_BOTH) .
                 $this->pad('HARGA', 18, ' ', STR_PAD_BOTH) .
                 $this->pad('JUMLAH', 22, ' ', STR_PAD_BOTH);
        $out[] = str_repeat('_', 132);

        $number = 1;
        $total = (int) ($sale['total_belanja'] ?? 0);
        $refund = (int) ($sale['refund_total'] ?? 0);
        $netTotal = max(0, $total - $refund);

        foreach ($details as $detail) {
            $name = strtoupper((string) ($detail->product?->nama_barang ?? $detail->nama_barang ?? $detail->kode_barang ?? '-'));
            $unit = strtoupper((string) ($detail->product?->satuan ?? $detail->satuan ?? 'Unit'));
            $qty = (float) ($detail->qty ?? 0);
            $price = (int) ($detail->harga_jual ?? 0);
            $subtotal = (int) ($detail->subtotal ?? round($qty * $price));

            // Rp sejajar rata kiri di awal kolom, nominal rata kanan (persis seperti foto hasil cetak)
            $hargaCol  = ' Rp ' . $this->pad(number_format($price, 0, ',', '.'), 12, ' ', STR_PAD_LEFT) . '  ';
            $jumlahCol = ' Rp ' . $this->pad(number_format($subtotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';

            $out[] = $this->pad(' ' . $number++, 6) .
                     $this->pad($name, 64) .
                     $this->pad($this->formatQty($qty), 10, ' ', STR_PAD_BOTH) .
                     $this->pad($unit, 12, ' ', STR_PAD_BOTH) .
                     $hargaCol .
                     $jumlahCol;
        }

        $out[] = '';
        $totalCol = ' Rp ' . $this->pad(number_format($netTotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';
        $out[] = $this->pad('', 92) .
                 $this->pad('TOTAL', 18, ' ', STR_PAD_BOTH) .
                 $totalCol;
        $out[] = str_repeat('_', 132);

        if ($refund > 0) {
            $out[] = $this->pad('* Catatan Refund: Rp ' . number_format($refund, 0, ',', '.'), 132);
        }

        $out[] = '';

        // ================= TANDA TANGAN =================
        $out[] = '   ' . $this->pad('HORMAT KAMI,', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('', 40, ' ', STR_PAD_BOTH);
        $out[] = '   ' . $this->pad('Yang Menyerahkan', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('Yang Menerima', 40, ' ', STR_PAD_BOTH);
        $out[] = '';
        $out[] = '';
        $out[] = '';
        $out[] = '   ' . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . "\x12\x1B\x32";

        return implode("\n", $out) . "\n";
    }

    /**
     * Membuat faktur teks khusus 80 kolom untuk printer dot-matrix Epson LQ.
     */
    public function generateInvoiceKhusus(array $sale, iterable $details): string
    {
        $out = [];

        $bigOn = "\x0F\x1B\x45\x1B\x30\x1B\x57\x01";
        $bigOff = "\x1B\x46\x1B\x57\x00";

        $out[] = $bigOn . $this->pad('39', 32) . $this->pad('FAKTUR / SURAT JALAN', 34, ' ', STR_PAD_LEFT) . $bigOff;

        $tgl = !empty($sale['tgl_transaksi']) ? $this->formatTanggalIndo((string) $sale['tgl_transaksi']) : '-';
        $out[] = $this->pad('', 70) . $this->pad('NO FAKTUR : ' . ($sale['no_invoice'] ?? '-'), 62, ' ', STR_PAD_LEFT);
        $out[] = $this->pad('', 70) . $this->pad('TANGGAL : ' . $tgl, 62, ' ', STR_PAD_LEFT);
        $out[] = str_repeat('_', 132);

        $pembeli    = strtoupper((string) ($sale['nama_pelanggan'] ?? '-'));
        $alamat     = strtoupper((string) ($sale['alamat_pelanggan'] ?? '-'));
        $pembayaran = !empty($sale['metode_bayar']) ? strtoupper((string) $sale['metode_bayar']) : 'CASH / TEMPO';

        $out[] = $this->pad('NAMA PELANGGAN : ' . $pembeli, 132);
        $out[] = $this->pad('ALAMAT         : ' . $alamat, 132);
        $out[] = $this->pad('PEMBAYARAN     : ' . $pembayaran, 132);
        $out[] = '';

        $out[] = $this->pad(' NO', 6) .
                 $this->pad('ITEM', 64) .
                 $this->pad('QTY', 10, ' ', STR_PAD_BOTH) .
                 $this->pad('SATUAN', 12, ' ', STR_PAD_BOTH) .
                 $this->pad('HARGA', 18, ' ', STR_PAD_BOTH) .
                 $this->pad('JUMLAH', 22, ' ', STR_PAD_BOTH);
        $out[] = str_repeat('_', 132);

        $number = 1;
        $total = (int) ($sale['total_belanja'] ?? 0);
        $refund = (int) ($sale['refund_total'] ?? 0);
        $netTotal = max(0, $total - $refund);

        foreach ($details as $detail) {
            $name = strtoupper((string) ($detail->product?->nama_barang ?? $detail->nama_barang ?? $detail->kode_barang ?? '-'));
            $unit = strtoupper((string) ($detail->product?->satuan ?? $detail->satuan ?? 'Unit'));
            $qty = (float) ($detail->qty ?? 0);
            $price = (int) ($detail->harga_jual ?? 0);
            $subtotal = (int) ($detail->subtotal ?? round($qty * $price));

            $hargaCol  = ' Rp ' . $this->pad(number_format($price, 0, ',', '.'), 12, ' ', STR_PAD_LEFT) . '  ';
            $jumlahCol = ' Rp ' . $this->pad(number_format($subtotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';

            $out[] = $this->pad(' ' . $number++, 6) .
                     $this->pad($name, 64) .
                     $this->pad($this->formatQty($qty), 10, ' ', STR_PAD_BOTH) .
                     $this->pad($unit, 12, ' ', STR_PAD_BOTH) .
                     $hargaCol .
                     $jumlahCol;
        }

        $out[] = '';
        $totalCol = ' Rp ' . $this->pad(number_format($netTotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';
        $out[] = $this->pad('', 92) .
                 $this->pad('GRAND TOTAL', 18, ' ', STR_PAD_BOTH) .
                 $totalCol;
        $out[] = str_repeat('_', 132);
        $out[] = '';

        $out[] = '   ' . $this->pad('HORMAT KAMI,', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('', 40, ' ', STR_PAD_BOTH);
        $out[] = '   ' . $this->pad('Yang Menyerahkan', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('Yang Menerima', 40, ' ', STR_PAD_BOTH);
        $out[] = '';
        $out[] = '';
        $out[] = '';
        $out[] = '   ' . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . "\x12\x1B\x32";

        return implode("\n", $out) . "\n";
    }

    /**
     * Membuat tiga rangkap surat jalan dalam satu aliran continuous.
     */
    public function generateDeliveryOrder(object $delivery, int $copies = 3): string
    {
        $labels = ['RANGKAP TOKO', 'RANGKAP SOPIR', 'RANGKAP PEMBELI'];
        $blocks = [];
        $copies = max(1, $copies);

        for ($copy = 0; $copy < $copies; $copy++) {
            $out = [];

            $logoBands = $this->buildLogoEscpBitImage('', 96, 72);

            $titleOn  = "\x12\x1B\x4D\x1B\x45\x1B\x33\x18";
            $titleOff = "\x0F\x1B\x50\x1B\x46";
            $fullTitle12 = $this->pad('TOKO BANGUNAN INDOSATU CIBOLANG', 96, ' ', STR_PAD_BOTH);
            $namaToko    = mb_substr($fullTitle12, 0, 70, 'UTF-8');
            $out[] = $titleOn . $namaToko . $titleOff . ($logoBands[0] ?? '');

            $subKopLines = [
                'Alamat : Jl. Raya cibolang cisaat kab. Sukabumi',
                'No tlp : 0857-2290-9552',
            ];

            foreach ($subKopLines as $idx => $subText) {
                $fullCenteredSub = $this->pad($subText, 132, ' ', STR_PAD_BOTH);
                $centeredSub     = mb_substr($fullCenteredSub, 0, 96, 'UTF-8');
                $band = $logoBands[$idx + 1] ?? '';
                $out[] = $centeredSub . $band;
            }

            $out[] = "\x0F\x1B\x46\x1B\x30";

            $noSJ  = $delivery->no_surat_jalan ?? ($delivery->no_invoice ?? '-');
            $tgl   = !empty($delivery->tgl_terbit) ? $this->formatTanggalIndo((string) $delivery->tgl_terbit) : '-';
            $label = $labels[$copy] ?? ('SALINAN ' . ($copy + 1));

            $out[] = $this->pad('SURAT JALAN (' . $label . ')', 70) . $this->pad('NO SJ   : ' . $noSJ, 62, ' ', STR_PAD_LEFT);
            $out[] = $this->pad('', 70) . $this->pad('TANGGAL : ' . $tgl, 62, ' ', STR_PAD_LEFT);
            $out[] = str_repeat('_', 132);

            $pembeli    = strtoupper((string) ($delivery->nama_pelanggan ?? '-'));
            $alamat     = strtoupper((string) ($delivery->alamat_tujuan ?? '-'));
            $sopir      = strtoupper((string) ($delivery->nama_sopir ?? '-'));
            $plat       = strtoupper((string) ($delivery->plat_nomor ?? '-'));
            $pembayaran = !empty($delivery->metode_bayar) ? strtoupper((string) $delivery->metode_bayar) : 'CASH / TEMPO';

            $out[] = $this->pad('NAMA PELANGGAN : ' . $pembeli, 82) . $this->pad('SOPIR : ' . $sopir, 50, ' ', STR_PAD_LEFT);
            $out[] = $this->pad('ALAMAT         : ' . $alamat, 82) . $this->pad('PLAT  : ' . $plat, 50, ' ', STR_PAD_LEFT);
            $out[] = $this->pad('PEMBAYARAN     : ' . $pembayaran, 132);
            $out[] = '';

            $out[] = $this->pad(' NO', 6) .
                     $this->pad('ITEM', 64) .
                     $this->pad('QTY', 10, ' ', STR_PAD_BOTH) .
                     $this->pad('SATUAN', 12, ' ', STR_PAD_BOTH) .
                     $this->pad('HARGA', 18, ' ', STR_PAD_BOTH) .
                     $this->pad('JUMLAH', 22, ' ', STR_PAD_BOTH);
            $out[] = str_repeat('_', 132);

            $grandTotal = 0;

            foreach ($delivery->details ?? [] as $index => $detail) {
                $name = strtoupper((string) ($detail->product?->nama_barang ?? $detail->kode_barang ?? '-'));
                $unit = strtoupper((string) ($detail->product?->satuan ?? 'Unit'));
                $qty = (float) ($detail->qty_kirim ?? 0);
                $subtotal = (int) ($detail->total_belanja ?? 0);
                $price = $qty > 0 ? (int) round($subtotal / $qty) : 0;
                $grandTotal += $subtotal;

                $hargaCol  = ' Rp ' . $this->pad(number_format($price, 0, ',', '.'), 12, ' ', STR_PAD_LEFT) . '  ';
                $jumlahCol = ' Rp ' . $this->pad(number_format($subtotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';

                $out[] = $this->pad(' ' . ($index + 1), 6) .
                         $this->pad($name, 64) .
                         $this->pad($this->formatQty($qty), 10, ' ', STR_PAD_BOTH) .
                         $this->pad($unit, 12, ' ', STR_PAD_BOTH) .
                         $hargaCol .
                         $jumlahCol;
            }

            $out[] = '';
            $totalCol = ' Rp ' . $this->pad(number_format($grandTotal, 0, ',', '.'), 16, ' ', STR_PAD_LEFT) . '  ';
            $out[] = $this->pad('', 92) .
                     $this->pad('TOTAL', 18, ' ', STR_PAD_BOTH) .
                     $totalCol;
            $out[] = str_repeat('_', 132);

            if (!empty($delivery->catatan)) {
                $out[] = $this->pad('Catatan : ' . (string) $delivery->catatan, 132);
            }

            $out[] = '';

            $out[] = '   ' . $this->pad('HORMAT KAMI,', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('', 40, ' ', STR_PAD_BOTH);
            $out[] = '   ' . $this->pad('Yang Menyerahkan', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('Yang Menerima', 40, ' ', STR_PAD_BOTH);
            $out[] = '';
            $out[] = '';
            $out[] = '';
            $out[] = '   ' . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . $this->pad('', 46) . $this->pad('(                      )', 40, ' ', STR_PAD_BOTH) . "\x12\x1B\x32";

            $blocks[] = implode("\n", $out);
        }

        return implode("\n\n\n\n", $blocks) . "\n";
    }

    private function formatTanggalIndo(string $dateStr): string
    {
        $ts = strtotime($dateStr);
        if ($ts === false) {
            return $dateStr;
        }

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $hari = (int) date('j', $ts);
        $bln  = $bulan[(int) date('n', $ts)] ?? date('m', $ts);
        $thn  = date('Y', $ts);

        return "{$hari} {$bln} {$thn}";
    }

    private function buildLogoEscpBitImage(string $imagePath = '', int $targetWidth = 96, int $targetHeight = 72): array
    {
        if (! extension_loaded('gd')) {
            return [];
        }

        $path = $imagePath !== '' ? $imagePath : (function_exists('public_path') ? public_path('logo.png') : '');
        if (! is_string($path) || $path === '' || ! is_file($path)) {
            $fallback = function_exists('base_path') ? base_path('public/logo.png') : '';
            $path = (is_string($fallback) && is_file($fallback)) ? $fallback : '';
        }
        if ($path === '' || ! is_file($path)) {
            return [];
        }

        $src = @imagecreatefrompng($path);
        if (! $src) {
            return [];
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);
        $dst = imagecreatetruecolor($targetWidth, $targetHeight);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        for ($y = 0; $y < $srcH; $y++) {
            for ($x = 0; $x < $srcW; $x++) {
                $rgba = imagecolorat($src, $x, $y);
                $a = ($rgba & 0x7F000000) >> 24;
                if ($a > 0) {
                    $r = ($rgba >> 16) & 0xFF;
                    $g = ($rgba >> 8) & 0xFF;
                    $b = $rgba & 0xFF;
                    $alpha = $a / 127;
                    $r = (int) round($r * (1 - $alpha) + 255 * $alpha);
                    $g = (int) round($g * (1 - $alpha) + 255 * $alpha);
                    $b = (int) round($b * (1 - $alpha) + 255 * $alpha);
                    imagesetpixel($src, $x, $y, imagecolorallocate($src, $r, $g, $b));
                }
            }
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcW, $srcH);

        $bands = [];
        $nL = $targetWidth & 0xFF;
        $nH = ($targetWidth >> 8) & 0xFF;
        // ESC * m=39 (chr(0x27)) = 24-dot triple-density (180x180 dpi)
        $header = "\x1B\x2A\x27" . chr($nL) . chr($nH);

        for ($band = 0; $band < (int) ceil($targetHeight / 24); $band++) {
            $bytes = '';
            $yBase = $band * 24;
            for ($x = 0; $x < $targetWidth; $x++) {
                for ($byteIdx = 0; $byteIdx < 3; $byteIdx++) {
                    $byte = 0;
                    for ($bit = 0; $bit < 8; $bit++) {
                        $y = $yBase + ($byteIdx * 8) + $bit;
                        if ($y >= $targetHeight) {
                            continue;
                        }
                        $rgb = imagecolorat($dst, $x, $y);
                        $r = ($rgb >> 16) & 0xFF;
                        $g = ($rgb >> 8) & 0xFF;
                        $b = ($rgb & 0xFF);
                        $luminance = (int) round(0.299 * $r + 0.587 * $g + 0.114 * $b);
                        if ($luminance < 170) {
                            $byte |= (1 << (7 - $bit));
                        }
                    }
                    $bytes .= chr($byte);
                }
            }
            $bands[] = $header . $bytes;
        }

        imagedestroy($src);
        imagedestroy($dst);

        return $bands;
    }

    private function formatQty(float|int $qty): string
    {
        $val = (float) $qty;
        if (floor($val) == $val) {
            return number_format($val, 0, ',', '.');
        }
        return rtrim(rtrim(number_format($val, 3, ',', '.'), '0'), ',');
    }

    private function pad(string $text, int $len, string $pad = ' ', int $type = STR_PAD_RIGHT): string
    {
        if (function_exists('mb_strimwidth') && function_exists('mb_strlen')) {
            $text = mb_strimwidth($text, 0, $len, '', 'UTF-8');
            $padding = $len - mb_strlen($text, 'UTF-8');
        } else {
            $text = substr($text, 0, $len);
            $padding = $len - strlen($text);
        }

        if ($padding <= 0) {
            return $text;
        }

        if ($type === STR_PAD_RIGHT) {
            return $text . str_repeat($pad, $padding);
        } elseif ($type === STR_PAD_LEFT) {
            return str_repeat($pad, $padding) . $text;
        } else {
            $left = (int) floor($padding / 2);
            $right = $padding - $left;
            return str_repeat($pad, $left) . $text . str_repeat($pad, $right);
        }
    }
}