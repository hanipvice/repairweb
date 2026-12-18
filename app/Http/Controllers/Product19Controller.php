<?php

namespace App\Http\Controllers;

use App\Models\TumtecNamaItem;

/**
 * Katalog inventaris Tumtec.
 *
 * Seluruh alur CRUD, export, dan endpoint DataTables diwarisi dari
 * BaseProductController. Berkas ini hanya memuat konfigurasi merk.
 */
class Product19Controller extends BaseProductController
{
    protected $slug = 'product19';

    protected $brandId = 19;

    protected $brandName = 'Tumtec';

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
        'tumtec_nama_item.nama_item',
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

    protected $idColumn = 'tumtec.id';

    protected $listJoin = [
        'tumtec_nama_item',
        'tumtec.nama_item_id',
        'tumtec_nama_item.id',
    ];

    protected $allProductColumns = [
        'MERK' => 'merk',
        'Serial Number' => 'serial_number',
        'Warranty Date' => 'warranty_date',
        'MITRA' => 'mitra',
    ];

    protected $namaItemClass = TumtecNamaItem::class;
}
