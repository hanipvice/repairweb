<?php

namespace App\Support\Sparepart;

/**
 * Satu-satunya sumber nama status unit sparepart, sebab keluar, dan aturan
 * perpindahan status. Sengaja tanpa dependensi apa pun.
 */
class StatusUnit
{
    const DIPESAN = 'dipesan';
    const BATAL = 'batal';
    const DI_LEMARI = 'di_lemari';
    const KELUAR = 'keluar';

    const SEBAB_DIPAKAI = 'dipakai';
    const SEBAB_HILANG = 'hilang';
    const SEBAB_RUSAK = 'rusak';
    const SEBAB_DIKEMBALIKAN = 'dikembalikan';

    /** Peta dari => daftar status tujuan yang diizinkan. */
    const PERPINDAHAN = [
        self::DIPESAN => [self::DI_LEMARI, self::BATAL],
        self::BATAL => [],
        self::DI_LEMARI => [self::KELUAR],
        // kembali ke lemari untuk dua hal: batal ambil (sebab dipakai) dan
        // koreksi catat keluar (hilang, rusak, dikembalikan). Pembatasan sebab
        // keluarnya menjadi tugas pemanggil
        self::KELUAR => [self::DI_LEMARI],
    ];

    public static function semua(): array
    {
        return [self::DIPESAN, self::BATAL, self::DI_LEMARI, self::KELUAR];
    }

    public static function sebabKeluar(): array
    {
        return [self::SEBAB_DIPAKAI, self::SEBAB_HILANG, self::SEBAB_RUSAK, self::SEBAB_DIKEMBALIKAN];
    }

    public static function bolehPindah(string $dari, string $ke): bool
    {
        return in_array($ke, self::PERPINDAHAN[$dari] ?? [], true);
    }
}
