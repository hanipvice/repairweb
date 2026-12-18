<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'product_others'.
 */
class Product17 extends BaseProduct
{
    protected $table = 'product_others';

    protected $fillable = [
        'MERK', 'NAMA ITEM', 'Serial Number', 'Warranty Date', 'MITRA'
    ];
}
