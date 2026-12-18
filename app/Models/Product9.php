<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'mts-series'.
 */
class Product9 extends BaseProduct
{
    protected $table = 'mts-series';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Module', 'Serial Number', 'SN Module', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
