<?php

namespace App\Support\Checkbook;

use App\Models\CheckBook;
use Illuminate\Database\Eloquent\Builder;

class CheckbookQuery
{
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
