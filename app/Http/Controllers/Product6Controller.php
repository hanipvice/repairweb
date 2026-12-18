<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris Z1C.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product6Controller extends BaseProductController
{
    protected $slug = 'product6';

    protected $brandId = 6;

    protected $brandName = 'Z1C';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'AC Adapter' => 'ac_adapter',
        'Battery BU-11' => 'battery',
        'Fiber Cleaver FC-6S' => 'fiber_cleaver_fc',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
