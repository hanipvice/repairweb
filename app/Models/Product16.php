<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'olp-ls dkk'.
 */
class Product16 extends BaseProduct
{
    protected $table = 'olp-ls dkk';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module Cap', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
