<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'lgx_box'.
 */
class Product12 extends BaseProduct
{
    protected $table = 'lgx_box';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
