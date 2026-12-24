<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SparepartType extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'sparepart_types';

    protected $fillable = [
        'nama',
        'brand_id',
        'model_cocok',
        'berseri',
        'batas_minimum',
    ];

    protected $casts = [
        'berseri' => 'boolean',
        'batas_minimum' => 'integer',
    ];

    public function unit()
    {
        return $this->hasMany(SparepartUnit::class);
    }
}
