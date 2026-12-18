<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'sendun'.
 */
class Product18 extends BaseProduct
{
    protected $table = 'sendun';

    protected $fillable = [
        'Incoming Date', 'MERK', 'nama_item_id', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
