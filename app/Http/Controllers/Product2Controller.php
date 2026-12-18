<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris JetFiber.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product2Controller extends BaseProductController
{
    protected $slug = 'product2';

    protected $brandId = 2;

    protected $brandName = 'JetFiber';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'AC Adapter' => 'ac_adapter',
        'Battery' => 'battery',
        'Fiber Cleaver FC-10' => 'fiber_cleaver_fc',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
