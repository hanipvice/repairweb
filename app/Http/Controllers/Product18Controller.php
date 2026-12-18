<?php

namespace App\Http\Controllers;

use App\Models\SendunNamaItem;

/**
 * Katalog inventaris Sendun.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product18Controller extends BaseProductController
{
    protected $slug = 'product18';

    protected $brandId = 18;

    protected $brandName = 'Sendun';

    protected $formColumns = [
        'Incoming Date' => 'incoming_date',
        'MERK' => 'merk',
        'nama_item_id' => 'nama_item_id',
        'Serial Number' => 'serial_number',
        'AC Adapter' => 'ac_adapter',
        'Battery' => 'battery',
        'Fiber Cleaver' => 'fiber_cleaver',
        'QR Code' => 'qr_code',
        'PID' => 'pid',
        'Delivery Date' => 'delivery_date',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];

    protected $listColumns = [
        'Incoming Date',
        'MERK',
        'sendun_nama_item.nama_item',
        'Serial Number',
        'AC Adapter',
        'Battery',
        'Fiber Cleaver',
        'QR Code',
        'PID',
        'Delivery Date',
        'Warranty Date',
        'MITRA',
    ];

    protected $idColumn = 'sendun.id';

    protected $listJoin = [
        'sendun_nama_item',
        'sendun.nama_item_id',
        'sendun_nama_item.id',
    ];

    protected $allProductColumns = [
        'MERK' => 'merk',
        'Serial Number' => 'serial_number',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];

    protected $namaItemClass = SendunNamaItem::class;
}
