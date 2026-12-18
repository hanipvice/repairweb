<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 't-81c'.
 */
class Product7 extends BaseProduct
{
    protected $table = 't-81c';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-11', 'Fiber Cleaver FC-6S', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
