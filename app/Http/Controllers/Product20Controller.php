<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris T-400S.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product20Controller extends BaseProductController
{
    protected $slug = 'product20';

    protected $brandId = 3;

    protected $brandName = 'T-400S';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'AC Adapter' => 'ac_adapter',
        'Battery BU-17' => 'battery',
        'Fiber Cleaver FC-7LS' => 'fiber_cleaver_fc',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
