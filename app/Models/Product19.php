<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'tumtec'.
 */
class Product19 extends BaseProduct
{
    protected $table = 'tumtec';

    protected $fillable = [
        'Incoming Date', 'MERK', 'nama_item_id', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
