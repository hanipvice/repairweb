<?php

namespace App\Support\Sparepart;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use RuntimeException;

/**
 * Membaca sheet sparepart menjadi baris seragam. Tidak menyentuh database.
 *
 * Yang dibaca hanya baris-barisnya. Sel ringkasan dan legenda di kanan sheet
 * diabaikan: rumus COUNTIF di berkas asli keliru rentangnya.
 */
class PembacaWorkbook
{
    /** Sheet yang dikenal => kolom statusnya. */
    const KOLOM_STATUS = [
        // Sumitomo
        'Mainboard' => 'J',
        'Sp Z2C' => 'G',
        'Sp Z1C' => 'G',
        'Sp T400S' => 'G',
        'Sp Accessories' => 'G',
        // Sendun / Tumtec
        'SP Sendun' => 'H',
        'SP Tumtec' => 'H',
    ];

    /**
     * Part Sendun dan Tumtec yang bernama sama bukan barang yang sama. Semua
     * jenis dari dua sheet ini diberi akhiran mesin, bukan hanya yang sekarang
     * kembar, supaya nama kembar di kemudian hari tidak mengubah nama jenis
     * yang sudah diimpor.
     */
    const AKHIRAN_MESIN = [
        'SP Sendun' => ' (Sendun)',
        'SP Tumtec' => ' (Tumtec)',
    ];

    const LABEL = 'Label';
    const STOCK = 'Stock';
    const USED = 'Used';

    public static function daftarSheet(string $path): array
    {
        return IOFactory::createReaderForFile($path)->listWorksheetNames($path);
    }

    /**
     * Baris berstatus Label, Stock, dan Used, urut seperti di sheet. Tiap baris:
     * sheet, baris, status, nama_jenis, serial, wo_no, serial_unit, pelanggan.
     *
     * nama_jenis diambil dari baris Label terdekat di atasnya (namanya ada di
     * kolom Customer), bukan dari kolom Spareparts yang sering disingkat:
     * "Mainboard" di bawah label SD-600S dan SD-400S adalah dua part berbeda.
     * Sheet di AKHIRAN_MESIN menambahkan nama mesinnya.
     *
     * serial hanya dari kolom "S/N Part". Kolom "SN Unit" adalah nomor seri
     * unit yang diperbaiki.
     *
     * @param array $dilewati diisi baris berisi data yang tidak diambil, dengan alasannya
     */
    public static function baca(string $path, string $sheet, string $kolomStatus, array &$dilewati = []): array
    {
        $pembaca = IOFactory::createReaderForFile($path);
        $pembaca->setReadDataOnly(true);
        $pembaca->setLoadSheetsOnly([$sheet]);
        $lembar = $pembaca->load($path)->getSheetByName($sheet);

        if ($lembar === null) {
            throw new RuntimeException("Sheet '{$sheet}' tidak ada di {$path}.");
        }

        list($barisJudul, $kolom) = self::cariJudul($lembar, $sheet, $kolomStatus);

        $hasil = [];
        $namaJenis = null;

        for ($no = $barisJudul + 1; $no <= $lembar->getHighestDataRow(); $no++) {
            $status = self::teks($lembar, $kolomStatus . $no);
            $pelanggan = self::teks($lembar, $kolom['pelanggan'] . $no);
            $namaBaris = self::teks($lembar, $kolom['nama'] . $no);
            $serial = self::nomor($lembar, $kolom['serial'], $no);

            if ($status === self::LABEL) {
                // label tanpa nama memutus kelompok: unit di bawahnya bukan milik label sebelumnya
                $namaJenis = $pelanggan === '' ? null : $pelanggan . (self::AKHIRAN_MESIN[$sheet] ?? '');
            }

            $dikenal = in_array($status, [self::LABEL, self::STOCK, self::USED], true);

            if (! $dikenal || $namaJenis === null) {
                if ($status !== '' || $pelanggan !== '' || $namaBaris !== '' || $serial !== null) {
                    $dilewati[] = [
                        'sheet' => $sheet,
                        'baris' => $no,
                        'alasan' => $dikenal
                            ? 'tidak ada baris Label di atasnya'
                            : ($status === '' ? 'status kosong' : "status tidak dikenal '{$status}'"),
                        'isi' => trim(implode(' | ', array_filter([$pelanggan, $namaBaris, (string) $serial], 'strlen'))),
                    ];
                }

                continue;
            }

            $unit = $status !== self::LABEL;

            $hasil[] = [
                'sheet' => $sheet,
                'baris' => $no,
                'status' => $status,
                'nama_jenis' => $namaJenis,
                'serial' => $unit ? $serial : null,
                'wo_no' => $unit ? self::nomor($lembar, $kolom['wo_no'], $no) : null,
                'serial_unit' => $unit ? self::nomor($lembar, $kolom['serial_unit'], $no) : null,
                'pelanggan' => $unit && $pelanggan !== '' ? $pelanggan : null,
            ];
        }

        return $hasil;
    }

    /**
     * Letak kolom berbeda antar sheet, jadi dibaca dari baris judul. Baris judul
     * adalah baris yang kolom statusnya berbunyi "Status".
     *
     * @return array [nomor baris judul, peta nama => huruf kolom (null bila tidak ada)]
     */
    private static function cariJudul(Worksheet $lembar, string $sheet, string $kolomStatus): array
    {
        for ($no = 1; $no <= 10; $no++) {
            if (self::teks($lembar, $kolomStatus . $no) !== 'Status') {
                continue;
            }

            $kolom = ['pelanggan' => null, 'nama' => null, 'serial' => null, 'wo_no' => null, 'serial_unit' => null];
            $pola = [
                'pelanggan' => '/^Customer( Name)?$/i',
                'nama' => '/^Spareparts( Name)?$/i',
                'serial' => '/^S\/N Part$/i',
                'wo_no' => '/^WO No\.?$/i',
                'serial_unit' => '/^S\/?N\.? Unit$/i',
            ];

            // hanya sampai kolom status; di kanannya legenda dan ringkasan
            foreach (range('A', $kolomStatus) as $huruf) {
                $judul = self::teks($lembar, $huruf . $no);

                foreach ($pola as $nama => $cocok) {
                    if (preg_match($cocok, $judul)) {
                        $kolom[$nama] = $huruf;
                    }
                }
            }

            if ($kolom['pelanggan'] === null || $kolom['nama'] === null) {
                throw new RuntimeException("Sheet '{$sheet}': kolom Customer atau Spareparts tidak ditemukan.");
            }

            return [$no, $kolom];
        }

        throw new RuntimeException("Sheet '{$sheet}': baris judul dengan 'Status' di kolom {$kolomStatus} tidak ditemukan.");
    }

    /** Sama dengan CheckbookFilter::ekspresiTeks(): CR, LF, TAB jadi spasi, lalu pangkas spasi. */
    private static function teks(Worksheet $lembar, string $alamat): string
    {
        if (! $lembar->cellExists($alamat)) {
            return '';
        }

        $sel = $lembar->getCell($alamat);
        $nilai = $sel->getValue();

        if ($nilai instanceof RichText) {
            $nilai = $nilai->getPlainText();
        } elseif ($sel->isFormula()) {
            $nilai = $sel->getOldCalculatedValue();
        } elseif (is_float($nilai) && floor($nilai) === $nilai) {
            // nomor seri angka jangan jadi 8.4E+11
            $nilai = number_format($nilai, 0, '', '');
        }

        return trim(str_replace(["\r", "\n", "\t"], ' ', (string) $nilai), ' ');
    }

    /** Nomor seri atau WO; kosong, "-", dan "------" berarti tidak ada. */
    private static function nomor(Worksheet $lembar, $huruf, int $no)
    {
        if ($huruf === null) {
            return null;
        }

        $nilai = self::teks($lembar, $huruf . $no);

        return preg_match('/^-*$/', $nilai) ? null : $nilai;
    }
}
