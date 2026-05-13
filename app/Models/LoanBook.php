<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\SoftDeletes;

class LoanBook extends Model
{
    use HasFactory;
    //use SoftDeletes;

    protected $fillable = [
         'loanbook_id', 
         'allproduct_id',
         'type_id',
         'loan_status_id',
         'kelengkapan',
         'peminjam',
         'peminjam_date',
         'pengirim',
         'kembali_date',
         'penerima'         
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
    
    public function loanstat()
    {
       return $this->belongsTo(LoanStatus::class, "loan_status_id", "id");
    }

    public function officer()
    {
       return $this->belongsTo(Officer::class);
    }

    public function allproduct()
    {
       return $this->belongsTo(AllProduct::class);
    }

}
