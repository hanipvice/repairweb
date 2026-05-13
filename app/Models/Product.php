<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'product';

    protected $fillable = [
        'unit_sn', 'battery_sn', 'adaptors', 'model', 'warranty_exp_date', 'others', 'check_in_date', 'officer_id', 'brand_id', 'type_id',
        'status', 'warranty_status'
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

    public function warrantystatus()
    {
       return $this->belongsTo(WarrantyStatus::class,'warranty_status','id');
    }

    public function brand()
    {
       return $this->belongsTo(Brand::class);
    }

    public function officer()
    {
       return $this->belongsTo(Officer::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function wo()
    {   
        return $this->hasOne('app\Models\WorkOrder');
    }
}


