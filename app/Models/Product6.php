<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'z1c'.
 */
class Product6 extends BaseProduct
{
    protected $table = 'z1c';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-11', 'Fiber Cleaver FC-6S', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
