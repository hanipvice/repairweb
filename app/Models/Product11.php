<?php

namespace App\Models;

/**
 * Katalog inventaris pada tabel 'otu-8k & 5k'.
 */
class Product11 extends BaseProduct
{
    protected $table = 'otu-8k & 5k';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module', 'SN Module / Switch (OSU)', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];
}
