<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris Z2C.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product4Controller extends BaseProductController
{
    protected $slug = 'product4';

    protected $brandId = 4;

    protected $brandName = 'Z2C';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'AC Adapter' => 'ac_adapter',
        'Battery BU-16' => 'battery',
        'Fiber Cleaver FC-6S' => 'fiber_cleaver_fc',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
