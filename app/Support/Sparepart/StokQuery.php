<?php

namespace App\Support\Sparepart;

use App\Models\SparepartType;
use App\Models\SparepartUnit;
use Illuminate\Support\Collection;

/**
 * Satu-satunya tempat stok sparepart dihitung. Stok tidak disimpan sebagai
 * angka: ia adalah jumlah unit berstatus di_lemari.
 */
class StokQuery
{
    /**
     * Satu baris per jenis part (yang belum dihapus), urut nama, dalam satu
     * query agregat. Atribut: id, nama, brand_id, brand (nama merek, boleh
     * null), model_cocok, berseri, batas_minimum, sisa, dipesan, menipis.
     */
    public static function ringkasan(): Collection
    {
        $kolom = [
            'sparepart_types.id',
            'sparepart_types.nama',
            // brand_id dipakai form sunting jenis, brand_name untuk ditampilkan
            'sparepart_types.brand_id',
            'sparepart_types.model_cocok',
            'sparepart_types.berseri',
            'sparepart_types.batas_minimum',
        ];

        // LEFT JOIN: jenis tanpa unit sama sekali tetap muncul dengan sisa 0
        $daftar = SparepartType::query()
            ->leftJoin('sparepart_units', 'sparepart_units.sparepart_type_id', '=', 'sparepart_types.id')
            ->leftJoin('brands', 'brands.id', '=', 'sparepart_types.brand_id')
            ->select($kolom)
            ->addSelect('brands.brand_name as brand')
            ->selectRaw(
                'SUM(CASE WHEN sparepart_units.status = ? THEN 1 ELSE 0 END) AS sisa',
                [StatusUnit::DI_LEMARI]
            )
            ->selectRaw(
                'SUM(CASE WHEN sparepart_units.status = ? THEN 1 ELSE 0 END) AS dipesan',
                [StatusUnit::DIPESAN]
            )
            ->groupBy(array_merge($kolom, ['brands.brand_name']))
            ->orderBy('sparepart_types.nama')
            ->get();

        return $daftar->toBase()->map(function (SparepartType $jenis) {
            // SUM() dari MySQL datang sebagai string
            $jenis->sisa = (int) $jenis->sisa;
            $jenis->dipesan = (int) $jenis->dipesan;
            // batas kosong berarti jenis ini tidak pernah ditandai, bukan batas 0
            $jenis->menipis = $jenis->batas_minimum !== null && $jenis->sisa <= $jenis->batas_minimum;

            return $jenis;
        });
    }

    public static function sisaDiLemari(int $jenisId): int
    {
        return SparepartUnit::where('sparepart_type_id', $jenisId)
            ->where('status', StatusUnit::DI_LEMARI)
            ->count();
    }

    /** Jenis yang menipis dan belum ada satu pun unit yang sedang dipesan. */
    public static function perluDipesan(): Collection
    {
        return self::ringkasan()
            ->filter(function (SparepartType $jenis) {
                return $jenis->menipis && $jenis->dipesan === 0;
            })
            ->values();
    }
}
