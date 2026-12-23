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
    private const OPERATOR_ATAU = ['=', 'contain'];

    private const OPERATOR_TANPA_NILAI = ['kosong', 'tidak kosong'];

    /**
     * Membuang baris cacat tanpa menggagalkan permintaan.
     *
     * @param mixed $raw masukan mentah dari request
     */
    public static function sanitize($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $filters = [];

        foreach ($raw as $baris) {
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

            if ($value === '' && ! in_array($operator, self::OPERATOR_TANPA_NILAI, true)) {
                continue;
            }

            if (ColumnRegistry::has($column) && ! in_array($operator, ColumnRegistry::operators($column), true)) {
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
                self::terapkanTeks($query, ColumnRegistry::sqlExpression($column), $filter, $boolean);
                break;

            default:
                throw new LogicException('Tipe kolom Check Book belum bisa difilter.');
        }
    }

    /** Setiap potongan dikurung sendiri karena whereRaw tidak menambahkan kurung. */
    private static function terapkanTeks($query, string $expr, array $filter, string $boolean): void
    {
        $terisi = "{$expr} IS NOT NULL AND TRIM({$expr}) <> ''";
        $nilai = mb_strtolower($filter['value']);

        switch ($filter['operator']) {
            case 'contain':
                // di SQL tertulis ESCAPE '\\', yaitu satu garis miring terbalik
                $query->whereRaw(
                    "LOWER(COALESCE({$expr}, '')) LIKE ? ESCAPE '\\\\'",
                    ['%' . self::escapeLike($nilai) . '%'],
                    $boolean
                );
                break;

            case '=':
                $query->whereRaw("LOWER(COALESCE({$expr}, '')) = ?", [$nilai], $boolean);
                break;

            case '<>':
                $query->whereRaw("({$terisi} AND LOWER({$expr}) <> ?)", [$nilai], $boolean);
                break;

            case 'kosong':
                $query->whereRaw("({$expr} IS NULL OR TRIM({$expr}) = '')", [], $boolean);
                break;

            case 'tidak kosong':
                $query->whereRaw("({$terisi})", [], $boolean);
                break;

            default:
                throw new LogicException('Operator filter tidak dikenal untuk kolom teks.');
        }
    }

    private static function escapeLike(string $nilai): string
    {
        // garis miring terbalik harus diganti paling dulu
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $nilai);
    }
}
