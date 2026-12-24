<?php

namespace App\Support\Checkbook;

use LogicException;

/**
 * Menerjemahkan baris filter [column, operator, value] menjadi syarat query.
 *
 * Kolom berbeda digabung AND. Pada kolom yang sama, '=' dan 'contain' digabung
 * OR; operator lain digabung AND. Ekspresi SQL hanya berasal dari
 * ColumnRegistry, sedangkan nilai selalu lewat parameter binding.
 */
class CheckbookFilter
{
    private const POLA_ANGKA = '^[0-9]+([.][0-9]+)?$';

    private const OPERATOR_ATAU = ['=', 'contain'];

    private const OPERATOR_TANPA_NILAI = ['kosong', 'tidak kosong'];

    private const BATAS_BARIS = 20;

    // modifier D: tanpa itu '$' masih menerima baris baru di ujung nilai
    private const POLA_TANGGAL = '/^\d{4}-\d{2}-\d{2}$/D';

    /**
     * Membuang baris cacat tanpa menggagalkan permintaan. Kolom di luar registry
     * ikut dibuang, dan hanya BATAS_BARIS baris pertama yang dikirim yang dibaca.
     *
     * @param mixed $raw masukan mentah dari request
     */
    public static function sanitize($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $filters = [];

        foreach (array_slice($raw, 0, self::BATAS_BARIS) as $baris) {
            if (! is_array($baris)) {
                continue;
            }

            $column = $baris['column'] ?? null;
            $operator = $baris['operator'] ?? null;
            // middleware ConvertEmptyStringsToNull mengubah '' menjadi null
            $value = $baris['value'] ?? '';

            if (! is_string($column) || ! is_string($operator) || ! is_scalar($value)) {
                continue;
            }

            $value = (string) $value;
            $tanpaNilai = in_array($operator, self::OPERATOR_TANPA_NILAI, true);

            if ($value === '' && ! $tanpaNilai) {
                continue;
            }

            // has() dulu: accessor registry melempar pada kunci tak dikenal
            if (! ColumnRegistry::has($column) || ! in_array($operator, ColumnRegistry::operators($column), true)) {
                continue;
            }

            $type = ColumnRegistry::type($column);

            if ($type === 'date' && ! $tanpaNilai && ! preg_match(self::POLA_TANGGAL, $value)) {
                continue;
            }

            if ($type === 'number' && ! $tanpaNilai && ! is_numeric($value)) {
                continue;
            }

            $filters[] = ['column' => $column, 'operator' => $operator, 'value' => $value];
        }

        return $filters;
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query hasil CheckbookQuery::base()
     * @param array $filters keluaran sanitize()
     */
    public static function apply($query, array $filters): void
    {
        $perKolom = [];

        foreach ($filters as $filter) {
            $perKolom[$filter['column']][] = $filter;
        }

        foreach ($perKolom as $column => $baris) {
            $atau = [];

            foreach ($baris as $filter) {
                if (in_array($filter['operator'], self::OPERATOR_ATAU, true)) {
                    $atau[] = $filter;
                } else {
                    self::terapkan($query, $column, $filter, 'and');
                }
            }

            if ($atau !== []) {
                $query->where(function ($kelompok) use ($column, $atau) {
                    foreach ($atau as $filter) {
                        self::terapkan($kelompok, $column, $filter, 'or');
                    }
                });
            }
        }
    }

    private static function terapkan($query, string $column, array $filter, string $boolean): void
    {
        $type = ColumnRegistry::type($column);

        switch ($type) {
            case 'text':
            case 'list':
                [$sql, $bindings] = self::syaratTeks(ColumnRegistry::sqlExpression($column), $filter);
                break;

            case 'date':
                [$sql, $bindings] = self::syaratTanggal(ColumnRegistry::sqlExpression($column), $filter);
                break;

            case 'number':
                [$sql, $bindings] = self::syaratAngka($column, $filter);
                break;

            default:
                throw new LogicException("Tipe kolom Check Book '{$type}' belum bisa difilter.");
        }

        // satu-satunya whereRaw: cabang tipe hanya mengembalikan potongan SQL, dan
        // semuanya dikurung di sini agar AND/OR di dalamnya tidak bocor keluar
        $query->whereRaw("({$sql})", $bindings, $boolean);
    }

    /**
     * Nilai hasil impor membawa pemisah baris di ujung: 4.494 dari 8.064 baris
     * allproduct.MITRA berakhir CR. CR bukan spasi padding, jadi tanpa
     * normalisasi '=' meleset dan '<>' justru meloloskan baris yang dimaksud.
     * Pemisah baris dan tab dijadikan spasi, lalu spasi di kedua ujung dibuang.
     * Sisi nilai dinormalkan dengan aturan sama di normalisasiTeks().
     *
     * CHAR(13/10/9), bukan '\r': literal berpenyangga backslash bergantung pada
     * sql_mode NO_BACKSLASH_ESCAPES.
     *
     * @param string $expr ekspresi dari ColumnRegistry, jangan pernah masukan pengguna
     */
    public static function ekspresiTeks(string $expr): string
    {
        $bersih = "COALESCE({$expr}, '')";

        foreach ([13, 10, 9] as $kode) {
            $bersih = "REPLACE({$bersih}, CHAR({$kode}), ' ')";
        }

        return "TRIM({$bersih})";
    }

    /** Pasangan PHP dari ekspresiTeks(): keduanya harus memangkas hal yang sama. */
    private static function normalisasiTeks(string $nilai): string
    {
        // trim dibatasi ' ' saja agar persis seperti TRIM() MySQL
        return trim(str_replace(["\r", "\n", "\t"], ' ', $nilai), ' ');
    }

    /** @return array [potongan SQL tanpa kurung luar, bindings] */
    private static function syaratTeks(string $expr, array $filter): array
    {
        // COALESCE di dalam ekspresiTeks() sudah menutup NULL, jadi tidak perlu IS NULL lagi
        $teks = self::ekspresiTeks($expr);
        $terisi = "{$teks} <> ''";
        $nilai = mb_strtolower(self::normalisasiTeks($filter['value']));

        switch ($filter['operator']) {
            case 'contain':
                // karakter escape '|' tidak bergantung pada sql_mode NO_BACKSLASH_ESCAPES
                return ["LOWER({$teks}) LIKE ? ESCAPE '|'", ['%' . self::escapeLike($nilai) . '%']];

            case '=':
                return ["LOWER({$teks}) = ?", [$nilai]];

            case '<>':
                return ["{$terisi} AND LOWER({$teks}) <> ?", [$nilai]];

            case 'kosong':
                return ["{$teks} = ''", []];

            case 'tidak kosong':
                return [$terisi, []];

            default:
                throw new LogicException('Operator filter tidak dikenal untuk kolom teks.');
        }
    }

    /**
     * Kolom tanggal bertipe text, jadi harus diubah dulu: urutan huruf bukan urutan
     * waktu. Yang kosong atau tak terbaca menjadi NULL. Dipakai juga oleh pengurutan
     * agar 'kosong' berarti sama di keduanya.
     *
     * @param string $expr ekspresi dari ColumnRegistry, jangan pernah masukan pengguna
     */
    public static function ekspresiTanggal(string $expr): string
    {
        // NULLIF: tanpa strict mode, STR_TO_DATE('') menghasilkan '0000-00-00', bukan NULL
        return "NULLIF(COALESCE(STR_TO_DATE({$expr}, '%d-%b-%Y'), STR_TO_DATE({$expr}, '%Y-%m-%d')), '0000-00-00')";
    }

    /**
     * Untuk angka yang tersimpan sebagai teks: REGEXP menjaga (tanpanya 'n/a' terbaca 0),
     * CAST membuat '9' lebih kecil daripada '100'. Selain angka menjadi NULL; nilai
     * negatif juga, karena tidak cocok polanya. Dipakai juga oleh pengurutan.
     *
     * @param string $expr ekspresi dari ColumnRegistry, jangan pernah masukan pengguna
     */
    public static function ekspresiAngka(string $expr): string
    {
        // '[.]', bukan '\.': literal string MySQL membuang '\' sehingga titik cocok dengan apa pun
        $pola = self::POLA_ANGKA;

        return "CASE WHEN {$expr} REGEXP '{$pola}' THEN CAST({$expr} AS DECIMAL(15,2)) ELSE NULL END";
    }

    /** @return array [potongan SQL tanpa kurung luar, bindings] */
    private static function syaratTanggal(string $expr, array $filter): array
    {
        $tanggal = self::ekspresiTanggal($expr);

        switch ($filter['operator']) {
            case '=':
            case '<=':
            case '>=':
                return ["{$tanggal} {$filter['operator']} ?", [$filter['value']]];

            case '<>':
                return ["{$tanggal} IS NOT NULL AND {$tanggal} <> ?", [$filter['value']]];

            case 'kosong':
                return ["{$tanggal} IS NULL", []];

            case 'tidak kosong':
                return ["{$tanggal} IS NOT NULL", []];

            default:
                throw new LogicException('Operator filter tidak dikenal untuk kolom tanggal.');
        }
    }

    /**
     * Kolom teks dibandingkan lewat ekspresiAngka(), kolom angka asli apa adanya.
     *
     * @return array [potongan SQL tanpa kurung luar, bindings]
     */
    private static function syaratAngka(string $column, array $filter): array
    {
        $expr = ColumnRegistry::sqlExpression($column);
        $angka = $expr;
        $kosong = "{$expr} IS NULL";
        $terisi = "{$expr} IS NOT NULL";

        if (ColumnRegistry::storedAsText($column)) {
            $angka = self::ekspresiAngka($expr);
            $kosong = "{$expr} IS NULL OR TRIM({$expr}) = ''";
            $terisi = "{$expr} IS NOT NULL AND TRIM({$expr}) <> ''";
        }

        switch ($filter['operator']) {
            case '=':
            case '<=':
            case '>=':
            case '<>':
                return ["{$angka} {$filter['operator']} ?", [$filter['value']]];

            case 'kosong':
                return [$kosong, []];

            case 'tidak kosong':
                return [$terisi, []];

            default:
                throw new LogicException('Operator filter tidak dikenal untuk kolom angka.');
        }
    }

    private static function escapeLike(string $nilai): string
    {
        // karakter escape itu sendiri harus diganti paling dulu
        return str_replace(['|', '%', '_'], ['||', '|%', '|_'], $nilai);
    }
}
