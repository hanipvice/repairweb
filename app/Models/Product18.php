<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product18 extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'sendun';

    protected $fillable = [
        'Incoming Date', 'MERK', 'nama_item_id', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver', 'QR Code', 'PID', 'Delivery Date', 'Warranty Date', 'MITRA'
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

    public function namaitem()
    {
       return $this->belongsTo(SendunNamaItem::class, "nama_item_id", "id");
    }
}


