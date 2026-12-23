<?php

namespace App\Support\Checkbook;

use InvalidArgumentException;
use LogicException;

/**
 * Sumber tunggal kolom Check Book yang bisa difilter, diurutkan, dan dicari.
 *
 * Registry ini juga whitelist: hanya ekspresi di sini yang boleh masuk ke SQL.
 * Alias tabelnya mengikuti CheckbookQuery::base().
 */
class ColumnRegistry
{
    private const OPERATORS = [
        'text' => ['contain', '=', '<>', 'kosong', 'tidak kosong'],
        'list' => ['=', '<>', 'kosong', 'tidak kosong'],
        'date' => ['=', '<=', '>=', '<>', 'kosong', 'tidak kosong'],
        'number' => ['=', '<=', '>=', '<>', 'kosong', 'tidak kosong'],
    ];

    /**
     * 'search' hanya diisi bila pencarian global memakai ekspresi lain.
     * 'stored_as_text' wajib untuk tipe number: true bila kolom databasenya teks,
     * sehingga filter harus menjaganya dengan REGEXP dan CAST.
     */
    private const COLUMNS = [
        'id' => ['label' => 'CBID', 'expr' => 'check_books.checkbook_id', 'type' => 'number', 'stored_as_text' => false, 'search' => 'CAST(check_books.checkbook_id AS CHAR)'],
        'check_in_date' => ['label' => 'Check In Date', 'expr' => 'check_books.check_in_date', 'type' => 'date'],
        'mitra' => ['label' => 'Mitra', 'expr' => 'allproduct.MITRA', 'type' => 'text'],
        'serialnumber' => ['label' => 'Serial Number', 'expr' => 'allproduct.`Serial Number`', 'type' => 'text'],
        'pstaff_name' => ['label' => 'Received By', 'expr' => 'offcb.staff_name', 'type' => 'list'],
        'wsstatus' => ['label' => 'Warranty Status', 'expr' => 'ws.status', 'type' => 'list'],
        'battery_sn' => ['label' => 'Additional Battery SN', 'expr' => 'check_books.battery_sn', 'type' => 'text'],
        'adaptors' => ['label' => 'Additional Adaptor', 'expr' => 'check_books.adaptors', 'type' => 'text'],
        'others' => ['label' => 'Others', 'expr' => 'check_books.others', 'type' => 'text'],
        'cbstaff_name' => ['label' => 'Sales ACC', 'expr' => 'offsales.staff_name', 'type' => 'list'],
        'pic_name' => ['label' => 'PIC Name', 'expr' => 'check_books.pic_name', 'type' => 'text'],
        'pic_no' => ['label' => 'PIC Mobile No', 'expr' => 'check_books.pic_no', 'type' => 'text'],
        'problem_desc' => ['label' => 'Problem Description', 'expr' => 'check_books.problem_desc', 'type' => 'text'],
        'action_plan' => ['label' => 'Action Plan', 'expr' => 'check_books.action_plan', 'type' => 'text'],
        'arccountsplicer' => ['label' => 'Arc Count Splicer', 'expr' => 'check_books.arccountsplicer', 'type' => 'number', 'stored_as_text' => true],
        'category' => ['label' => 'Repair Category', 'expr' => 'repair_categories.category', 'type' => 'list'],
        'target_date_completion' => ['label' => 'Target Date of Completion', 'expr' => 'check_books.target_date_completion', 'type' => 'date'],
        'date_departure' => ['label' => 'Date of Departure to Principal', 'expr' => 'check_books.date_departure', 'type' => 'date'],
        'date_arrival' => ['label' => 'Date of Arrival from Principal', 'expr' => 'check_books.date_arrival', 'type' => 'date'],
        'proggress_remark' => ['label' => 'Progress Remark', 'expr' => 'check_books.proggress_remark', 'type' => 'text'],
        'actual_date_completion' => ['label' => 'Actual Date of Completion', 'expr' => 'check_books.actual_date_completion', 'type' => 'date'],
        'check_out_date' => ['label' => 'Check Out Date', 'expr' => 'check_books.check_out_date', 'type' => 'date'],
        'work_order_approved_date' => ['label' => 'WO Approved Date', 'expr' => 'check_books.work_order_approved_date', 'type' => 'date'],
        'crstatus' => ['label' => 'Repair Status', 'expr' => 'repair_statuses.status', 'type' => 'list'],
        'payment_status' => ['label' => 'Payment Status', 'expr' => 'payment_statuses.status', 'type' => 'list'],
        'wstatus' => ['label' => 'WO Status', 'expr' => 'work_order_statuses.status', 'type' => 'list'],
    ];

    public static function all(): array
    {
        return self::COLUMNS;
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, self::COLUMNS);
    }

    public static function label(string $key): string
    {
        return self::definition($key)['label'];
    }

    public static function type(string $key): string
    {
        return self::definition($key)['type'];
    }

    /** Hanya untuk kolom number; entri tanpa penanda sengaja gagal, bukan ditebak. */
    public static function storedAsText(string $key): bool
    {
        $column = self::definition($key);

        if (! isset($column['stored_as_text'])) {
            // kunci aman disebut: definition() sudah memastikan ia berasal dari registry
            throw new LogicException("Kolom Check Book '{$key}' tidak mendeklarasikan 'stored_as_text'; kolom bertipe number wajib mengisinya.");
        }

        return $column['stored_as_text'];
    }

    public static function sqlExpression(string $key): string
    {
        return self::definition($key)['expr'];
    }

    public static function searchExpression(string $key): string
    {
        $column = self::definition($key);

        return $column['search'] ?? $column['expr'];
    }

    public static function operators(string $key): array
    {
        return self::OPERATORS[self::type($key)];
    }

    /**
     * Nilai yang benar-benar muncul di hasil join, bukan isi tabel acuan, supaya
     * setiap nama yang tampil di grid bisa difilter, termasuk officer yang sudah
     * soft-deleted atau yang posisinya tidak sesuai dengan kolomnya.
     */
    public static function choices(string $key): array
    {
        $column = self::definition($key);

        if ($column['type'] !== 'list') {
            return [];
        }

        return CheckbookQuery::base()
            ->distinct()
            ->orderBy($column['expr'])
            ->pluck($column['expr'])
            ->filter(function ($value) {
                return trim((string) $value) !== '';
            })
            ->values()
            ->all();
    }

    public static function searchableExpressions(): array
    {
        return array_map([self::class, 'searchExpression'], array_keys(self::COLUMNS));
    }

    private static function definition(string $key): array
    {
        if (! self::has($key)) {
            // kunci sengaja tidak disebut: masukan pengguna tidak boleh masuk ke log atau halaman error
            throw new InvalidArgumentException('Kolom Check Book tidak dikenal.');
        }

        return self::COLUMNS[$key];
    }
}
