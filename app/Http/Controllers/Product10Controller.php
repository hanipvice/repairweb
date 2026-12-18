<?php

namespace App\Http\Controllers;

/**
 * Katalog inventaris SFP.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product10Controller extends BaseProductController
{
    protected $slug = 'product10';

    protected $brandId = 10;

    protected $brandName = 'SFP';

    protected $formColumns = [
        'Type' => 'type',
        'Rate' => 'rate',
        'Wavelenght' => 'wavelenght',
        'Vendor' => 'vendor',
        'SN' => 'sn',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];

    protected $allProductColumns = [
        'MERK' => 'vendor',
        'NAMA ITEM' => 'type',
        'Serial Number' => 'sn',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];
}
