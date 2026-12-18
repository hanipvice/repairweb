<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris OTU-8K & 5K.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product11Controller extends BaseProductController
{
    protected $slug = 'product11';

    protected $brandId = 11;

    protected $brandName = 'OTU-8K & 5K';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Module' => 'module',
        'SN Module / Switch (OSU)' => 'sn_module_switch',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
