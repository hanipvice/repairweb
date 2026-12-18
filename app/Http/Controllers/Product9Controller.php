<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris MTS-SERIES.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product9Controller extends BaseProductController
{
    protected $slug = 'product9';

    protected $brandId = 9;

    protected $brandName = 'MTS-SERIES';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Module' => 'module',
        'Serial Number' => 'serial_number',
        'SN Module' => 'sn_module',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
