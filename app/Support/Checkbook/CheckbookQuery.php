<?php

namespace App\Support\Checkbook;

use App\Models\CheckBook;
use Illuminate\Database\Eloquent\Builder;

class CheckbookQuery
{
    /**
     * Satu-satunya jalur penyaringan grid Check Book dan Export: query dasar,
     * pencarian global, lalu filter tersusun, semuanya digabung AND.
     *
     * @param mixed $rawFilters masukan mentah dari request; disaring di sini
     */
    public static function filtered($rawFilters, string $search): Builder
    {
        $query = self::base();

        if ($search !== '') {
            $like = '%' . mb_strtolower($search, 'UTF-8') . '%';
            $searchableColumns = ColumnRegistry::searchableExpressions();

            $query->where(function ($q) use ($searchableColumns, $like) {
                foreach ($searchableColumns as $idx => $col) {
                    $method = $idx === 0 ? 'whereRaw' : 'orWhereRaw';
                    $q->{$method}("LOWER(COALESCE({$col}, '')) LIKE ?", [$like]);
                }
            });
        }

        CheckbookFilter::apply($query, CheckbookFilter::sanitize($rawFilters));

        return $query;
    }

    /**
     * Urutan grid Check Book dan Export. Kolom di luar registry jatuh ke
     * checkbook_id, yang juga menjadi penentu bila nilainya sama.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query hasil base() atau filtered()
     * @param string $direction 'asc' atau 'desc'; disisipkan ke SQL, jadi selain itu dianggap 'desc'
     */
    public static function sort($query, string $columnKey, string $direction): void
    {
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        if (! ColumnRegistry::has($columnKey)) {
            $query->orderBy('check_books.checkbook_id', $direction);
        } else {
            // orderByRaw: orderBy() mengutip ulang backtick pada allproduct.`Serial Number`
            $expr = ColumnRegistry::sqlExpression($columnKey);
            $type = ColumnRegistry::type($columnKey);

            if ($type === 'date') {
                $expr = CheckbookFilter::ekspresiTanggal($expr);
            } elseif ($type === 'number' && ColumnRegistry::storedAsText($columnKey)) {
                $expr = CheckbookFilter::ekspresiAngka($expr);
            }

            $query->orderByRaw("{$expr} {$direction}");
        }

        // Deterministic tie-breaker
        if ($columnKey !== 'id') {
            $query->orderBy('check_books.checkbook_id', 'desc');
        }
    }

    /**
     * Gabungan join bersama untuk grid Check Book dan Export. Tanpa penyaring,
     * urutan, maupun pilihan kolom; itu urusan pemanggil.
     */
    public static function base(): Builder
    {
        return CheckBook::query()
            ->leftJoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
            ->leftJoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
            ->leftJoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
            ->leftJoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
            ->leftJoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
            ->leftJoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
            ->leftJoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
            ->leftJoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
            ->leftJoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
            ->leftJoin('types', 'check_books.type_id', '=', 'types.id');
    }
}
