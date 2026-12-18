<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'sfp'.
 */
class Product10 extends BaseProduct
{
    protected $table = 'sfp';

    protected $fillable = [
        'Type', 'Rate', 'Wavelenght', 'Vendor', 'SN', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA', 'Box'
    ];
}
