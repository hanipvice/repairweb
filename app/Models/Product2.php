<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'jetfiber'.
 */
class Product2 extends BaseProduct
{
    protected $table = 'jetfiber';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver FC-10', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
