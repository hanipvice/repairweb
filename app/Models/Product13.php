<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product13 extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'mts-5800';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Module', 'Serial Number', 'Adapter', 'Battery', 'Module TEM', 'Antena GPS TAOGLAS', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d h:i:s',
        'updated_at' => 'datetime:Y-m-d h:i:s',
    ];
    public function getCreatedAtAttribute($value)
    {
        return Carbon::createFromTimestamp(strtotime($value))
            ->timezone('Asia/Jakarta')
            ->toDateTimeString();
    }
    public function getUpdatedAtAttribute($value)
    {
        return $this->getCreatedAtAttribute($value);
    }
}


