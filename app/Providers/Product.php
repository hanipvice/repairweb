<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $table = "product";
    protected $primaryKey = "id";
    protected $fillable = [
        'unit_sn', 'batter_sn', 'adaptors', 'model', 'warranty_exp_date', 'others', 'check_in_date', 'officer_id', 'brand_id', 'type_id',
        'status', 'warranty_status'
    ];
}
