<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'mts-5800'.
 */
class Product13 extends BaseProduct
{
    protected $table = 'mts-5800';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Module', 'Serial Number', 'Adapter', 'Battery', 'Module TEM', 'Antena GPS TAOGLAS', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
