<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'smartotdr'.
 */
class Product8 extends BaseProduct
{
    protected $table = 'smartotdr';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Dynamic Range', 'Serial Number', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
