<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris SMARTOTDR.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product8Controller extends BaseProductController
{
    protected $slug = 'product8';

    protected $brandId = 8;

    protected $brandName = 'SMARTOTDR';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Dynamic Range' => 'dynamic_range',
        'Serial Number' => 'serial_number',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
