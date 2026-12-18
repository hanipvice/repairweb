<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'z2c'.
 */
class Product4 extends BaseProduct
{
    protected $table = 'z2c';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-16', 'Fiber Cleaver FC-6S', 'QR Code','SOC Holder', 'FHS-SOC', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
