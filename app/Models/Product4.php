<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product4 extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'z2c';

    protected $fillable = [
        'Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-16', 'Fiber Cleaver FC-6S', 'QR Code','SOC Holder', 'FHS-SOC', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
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


