<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparepartUnitLog extends Model
{
    protected $table = 'sparepart_unit_logs';

    // tabelnya hanya punya created_at
    public $timestamps = false;

    protected $fillable = [
        'sparepart_unit_id',
        'dari_status',
        'ke_status',
        'sebab',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function (SparepartUnitLog $log) {
            if ($log->created_at === null) {
                $log->created_at = $log->freshTimestamp();
            }
        });
    }
}
