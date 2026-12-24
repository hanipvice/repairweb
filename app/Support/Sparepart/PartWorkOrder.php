<?php

namespace App\Support\Sparepart;

use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;

/**
 * Menyambungkan part yang diambil teknisi ke empat slot part_N_name Work Order.
 *
 * Harga (part_N_price) hanya berpasangan dengan nama lewat nomor slotnya, dan
 * pasangan itu tercetak di quotation pelanggan. Karena itu nama yang sudah ada
 * tidak pernah dipindah atau ditimpa; stok hanya mengisi slot yang belum ada
 * nama maupun harganya.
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
     * Keterangan riwayat untuk batal ambil dari sebuah Check Book. Unit yang
     * dibatalkan tidak lagi menyimpan check_book_id, jadi teks inilah satu-satunya
     * jejaknya; penulis dan pembacanya harus memakai method ini.
     */
    public static function jejakBatal($cbid): string
    {
        return 'Batal ambil dari CB ' . $cbid;
    }

    /**
     * Nama part yang pernah dibatalkan pengambilannya dari Check Book ini dan unit
     * itu tidak sedang diambil lagi untuknya. Satu unit satu baris.
     */
    public static function namaDibatalkan(int $checkBookId, $cbid): array
    {
        $unitDibatalkan = SparepartUnitLog::where('dari_status', StatusUnit::KELUAR)
            ->where('ke_status', StatusUnit::DI_LEMARI)
            ->where('keterangan', self::jejakBatal($cbid))
            ->pluck('sparepart_unit_id');

        return SparepartUnit::with('jenis')
            ->whereIn('id', $unitDibatalkan)
            ->get()
            ->reject(function (SparepartUnit $unit) use ($checkBookId) {
                return $unit->status === StatusUnit::KELUAR
                    && $unit->sebab_keluar === StatusUnit::SEBAB_DIPAKAI
                    && (int) $unit->check_book_id === $checkBookId;
            })
            ->map(function (SparepartUnit $unit) {
                return trim($unit->jenis->nama);
            })
            ->values()
            ->all();
    }

    /**
     * Tempatkan nama dari stok ke slot. Nama yang sudah ada di sebuah slot diakui
     * di situ (satu slot untuk satu unit), sisanya mengisi slot kosong dari atas.
     * Slot tanpa nama tetapi sudah berharga dianggap terisi: harga itu bukan untuk
     * part ini. Menerapkannya dua kali menghasilkan susunan yang sama.
     *
     * @param  array  $slot  empat nama yang sekarang ada di Work Order
     * @param  array  $namaStok  hasil namaDiambil()
     * @param  array  $harga  empat harga, urutannya sama dengan $slot
     * @return array  'nama' => empat nama, 'dariStok' => [indeks => true],
     *                'sisa' => nama stok yang tidak kebagian slot
     */
    public static function susun(array $slot, array $namaStok, array $harga): array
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
            if ($belum && self::kunci($isi) === '' && ! self::berharga($harga[$i])) {
                $slot[$i] = array_shift($belum);
                $dariStok[$i] = true;
            }
        }

        return ['nama' => $slot, 'dariStok' => $dariStok, 'sisa' => $belum];
    }

    /**
     * Slot yang perlu dilihat admin sebelum quotation dicetak.
     *
     * @param  array  $susunan  hasil susun()
     * @param  array  $harga  empat harga
     * @param  array  $namaBatal  hasil namaDibatalkan()
     * @return array  'tanpaHarga', 'dikembalikan', dan 'hargaTanpaNama',
     *                masing-masing [indeks => true]
     */
    public static function perhatian(array $susunan, array $harga, array $namaBatal): array
    {
        $tanpaHarga = [];
        foreach (array_keys($susunan['dariStok']) as $i) {
            if (! self::berharga($harga[$i])) {
                $tanpaHarga[$i] = true;
            }
        }

        // satu pembatalan menandai satu slot; dicari dari bawah karena slot atas
        // lebih dulu diakui oleh unit yang masih diambil
        $dikembalikan = [];
        foreach ($namaBatal as $nama) {
            foreach (array_reverse($susunan['nama'], true) as $i => $isi) {
                if (! isset($susunan['dariStok'][$i]) && ! isset($dikembalikan[$i])
                    && self::kunci($isi) === self::kunci($nama)) {
                    $dikembalikan[$i] = true;
                    break;
                }
            }
        }

        // slot yang susun() lewati karena sudah berharga: harganya tetap tercetak
        // di quotation walau keterangannya kosong
        $hargaTanpaNama = [];
        foreach ($susunan['nama'] as $i => $isi) {
            if (self::berharga($harga[$i]) && self::kunci($isi) === '') {
                $hargaTanpaNama[$i] = true;
            }
        }

        return [
            'tanpaHarga' => $tanpaHarga,
            'dikembalikan' => $dikembalikan,
            'hargaTanpaNama' => $hargaTanpaNama,
        ];
    }

    /**
     * Penanda perhatian() sebagai kalimat siap tampil, urut jenis lalu nomor slot.
     * Form edit dan pesan setelah simpan memakainya bersama, supaya keduanya
     * berbunyi sama.
     *
     * @param  array  $perhatian  hasil perhatian()
     */
    public static function kalimatPerhatian(array $perhatian): array
    {
        $akhiran = [
            'tanpaHarga' => 'belum ada harga.',
            'dikembalikan' => 'sudah dikembalikan.',
            'hargaTanpaNama' => 'ada harga tapi nama kosong. Barisnya akan tercetak di quotation dengan keterangan kosong.',
        ];

        $kalimat = [];
        foreach ($akhiran as $jenis => $kalimatnya) {
            foreach (array_keys($perhatian[$jenis]) as $i) {
                $kalimat[] = 'Part ' . ($i + 1) . ': ' . $kalimatnya;
            }
        }

        return $kalimat;
    }

    /** Syaratnya sama dengan pdf/workorder.blade.php: tanpa ini baris part tidak tercetak. */
    private static function berharga($harga): bool
    {
        return ! in_array((string) $harga, ['', '0'], true);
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
