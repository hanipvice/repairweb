<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 't-82c'.
 */
class Product5 extends BaseProduct
{
    protected $table = 't-82c';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-16', 'Fiber Cleaver FC-6RS', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
