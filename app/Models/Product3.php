<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 't-400s'.
 */
class Product3 extends BaseProduct
{
    protected $table = 't-400s';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-15', 'Fiber Cleaver FC-5S', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
