<?php

namespace App\Support\Sparepart;

use App\Models\SparepartUnit;

/**
 * Menyambungkan part yang diambil teknisi ke empat slot part_N_name Work Order.
 *
 * Harga (part_N_price) hanya berpasangan dengan nama lewat nomor slotnya, dan
 * pasangan itu tercetak di quotation pelanggan. Karena itu nama yang sudah ada
 * tidak pernah dipindah atau ditimpa; stok hanya mengisi slot yang kosong.
 */
class PartWorkOrder
{
    const JUMLAH_SLOT = 4;

    /**
     * Nama part yang diambil untuk satu Check Book, urut waktu pengambilan.
     * Satu unit satu baris, jadi dua unit sejenis muncul dua kali.
     *
     * @param  int  $checkBookId  check_books.id, BUKAN CBID (check_books.checkbook_id)
     */
    public static function namaDiambil(int $checkBookId): array
    {
        return SparepartUnit::with('jenis')
            ->where('check_book_id', $checkBookId)
            ->where('status', StatusUnit::KELUAR)
            ->where('sebab_keluar', StatusUnit::SEBAB_DIPAKAI)
            ->orderBy('diambil_pada')
            ->orderBy('id')
            ->get()
            ->map(function (SparepartUnit $unit) {
                return trim($unit->jenis->nama);
            })
            ->all();
    }

    /**
     * Tempatkan nama dari stok ke slot. Nama yang sudah ada di sebuah slot diakui
     * di situ (satu slot untuk satu unit), sisanya mengisi slot kosong dari atas.
     * Menerapkannya dua kali menghasilkan susunan yang sama.
     *
     * @param  array  $slot  empat nama yang sekarang ada di Work Order
     * @param  array  $namaStok  hasil namaDiambil()
     * @return array  'nama' => empat nama, 'dariStok' => [indeks => true],
     *                'sisa' => nama stok yang tidak kebagian slot
     */
    public static function susun(array $slot, array $namaStok): array
    {
        $dariStok = [];
        $belum = [];

        foreach ($namaStok as $nama) {
            foreach ($slot as $i => $isi) {
                if (! isset($dariStok[$i]) && self::kunci($isi) === self::kunci($nama)) {
                    $dariStok[$i] = true;
                    continue 2;
                }
            }

            $belum[] = $nama;
        }

        foreach ($slot as $i => $isi) {
            if ($belum && self::kunci($isi) === '') {
                $slot[$i] = array_shift($belum);
                $dariStok[$i] = true;
            }
        }

        return ['nama' => $slot, 'dariStok' => $dariStok, 'sisa' => $belum];
    }

    /**
     * Bentuk pembanding: beda huruf besar dan spasi dianggap nama yang sama,
     * supaya part yang sudah diketik admin tidak tercantum dua kali.
     */
    private static function kunci($nama): string
    {
        return strtolower(preg_replace('/\s+/', '', (string) $nama));
    }
}
