<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'jw fiber ranger'.
 */
class Product1 extends BaseProduct
{
    protected $table = 'jw fiber ranger';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
