<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'onx-630'.
 */
class Product15 extends BaseProduct
{
    protected $table = 'onx-630';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module', 'Adapter', 'Battery', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
