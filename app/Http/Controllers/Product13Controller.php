<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris MTS-5800.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product13Controller extends BaseProductController
{
    protected $slug = 'product13';

    protected $brandId = 13;

    protected $brandName = 'MTS-5800';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Module' => 'module',
        'Serial Number' => 'serial_number',
        'Adapter' => 'adapter',
        'Battery' => 'battery',
        'Module TEM' => 'module_tem',
        'Antena GPS TAOGLAS' => 'antena_gps_taoglas',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
