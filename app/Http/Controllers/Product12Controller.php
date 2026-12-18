<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris LGX_BOX.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product12Controller extends BaseProductController
{
    protected $slug = 'product12';

    protected $brandId = 12;

    protected $brandName = 'LGX_BOX';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'NAMA ITEM' => 'nama_item',
        'Serial Number' => 'serial_number',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
