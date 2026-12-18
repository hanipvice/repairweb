<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris ONX-630.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product15Controller extends BaseProductController
{
    protected $slug = 'product15';

    protected $brandId = 15;

    protected $brandName = 'ONX-630';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Module' => 'module',
        'Adapter' => 'adapter',
        'Battery' => 'battery',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
