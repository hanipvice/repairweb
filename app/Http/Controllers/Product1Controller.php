<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris JW Fiber Ranger.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product1Controller extends BaseProductController
{
    protected $slug = 'product1';

    protected $brandId = 1;

    protected $brandName = 'JW Fiber Ranger';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
