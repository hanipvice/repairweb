<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrder extends Model
{
    use HasFactory;
    //use SoftDeletes;

    protected $fillable = [
        'wo_no',
        'wo_date',
        'company_address',
        'service_price',
        'total_parts_price',
        'shipment_address',
        'shipment_price',
        'insurance_price',
        'packing_price',
        'grand_total',
        'officer_id',
        'shipment_type',
        'work_order_status_id',
        'approve_pic_name',
        'approve_pic_email',
        'approve_pic_mobile',
        'invoice_status',
        'invoice_number',
        'checkbook_id',
        'sendemail'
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
    public function workorderstatus()
    {
       return $this->belongsTo(WorkOrderStatus::class,'work_order_status_id','id');
    }

    public function officer()
    {
       return $this->belongsTo(Officer::class);
    }

    public function detailWorkOrder()
    {
        return $this->hasMany(DetailWorkOrder::class,'work_order_id', 'id');
    }

    public function checkBook()
    {
        return $this->belongsTo(CheckBook::class, 'checkbook_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
