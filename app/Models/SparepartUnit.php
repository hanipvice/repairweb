<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparepartUnit extends Model
{
    use HasFactory;

    protected $table = 'sparepart_units';

    protected $fillable = [
        'sparepart_type_id',
        'serial',
        'status',
        'sebab_keluar',
        'check_book_id',
        'keterangan',
        'diambil_oleh',
        'diambil_pada',
        'masuk_pada',
    ];

    protected $casts = [
        'diambil_pada' => 'datetime',
    ];

    public function jenis()
    {
        return $this->belongsTo(SparepartType::class, 'sparepart_type_id');
    }
}
