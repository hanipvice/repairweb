<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\SoftDeletes;

class CheckBook extends Model
{
    use HasFactory;
    //use SoftDeletes;

    protected $fillable = [
         'checkbook_id',
         'check_in_date',
         'pic_name',
         'pic_no',
         'battery_sn',
         'adaptors',
         'others',
         'problem_desc',
         'action_plan',
         'arccountsplicer',
         'target_date_completion',
         'date_departure',
         'date_arrival',
         'proggress_remark',
         'actual_date_completion',
         'check_out_date',
         'work_order_approved_date',
         'received_by_id',
         'officer_id',
         'product_id',
         'allproduct_id',
         'type_id',
         'warranty_status_id',
         'repair_category_id',
         'repair_status_id',
         'payment_status_id',
         'work_order_status_id'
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

    public function position()
    {
       return $this->belongsTo(Position::class);
    }

    public function repaircat()
    {
       return $this->belongsTo(RepairCategory::class, "repair_category_id", "id");
    }
    public function repairstat()
    {
       return $this->belongsTo(RepairStatus::class, "repair_status_id", "id");
    }

    public function officer()
    {
       return $this->belongsTo(Officer::class);
    }

    public function product()
    {
       return $this->belongsTo(Product::class);
    }

    public function workorderstatus()
    {
       return $this->belongsTo(WorkOrderStatus::class,'work_order_status_id','id');
    }


}
