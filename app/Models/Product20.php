<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 't-402s'.
 */
class Product20 extends BaseProduct
{
    protected $table = 't-402s';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-17', 'Fiber Cleaver FC-7LS', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
