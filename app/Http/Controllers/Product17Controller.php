<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris Other.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product17Controller extends BaseProductController
{
    protected $slug = 'product17';

    protected $brandId = 17;

    protected $brandName = 'Other';

    protected $formColumns = [
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Warranty Date' => '',
        'MITRA' => 'mitra',
    ];

    /**
     * Kolom Warranty Date sengaja disembunyikan di view product17
     * (lihat <th> dan daftar columns pada index.blade.php), namun tetap
     * ikut dicari.
     *
     * @var array
     */
    protected $hiddenRowKeys = [4];

    protected $allProductColumns = [
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Warranty Date' => '',
        'MITRA' => 'mitra',
    ];
}
