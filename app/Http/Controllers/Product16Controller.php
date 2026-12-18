<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris OLP-LS dkk.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product16Controller extends BaseProductController
{
    protected $slug = 'product16';

    protected $brandId = 16;

    protected $brandName = 'OLP-LS dkk';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Module Cap' => 'module_cap',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
