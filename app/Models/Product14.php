<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'dsp-360'.
 */
class Product14 extends BaseProduct
{
    protected $table = 'dsp-360';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'PID', 'Delivery Date', 'Warranty Date','MITRA'
    ];
}
