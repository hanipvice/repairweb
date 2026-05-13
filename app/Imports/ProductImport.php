<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Product([
            'unit_sn' => $row[1],
            'battery_sn' => $row[2],
            'adaptors' => $row[3],
            'model' => $row[4],
            'warranty_exp_date' => $row[5],
            'others' => $row[6],
            'check_in_date' => $row[7],
            'officer_id' => $row[8],
            'brand_id' => $row[9],
            'type_id' => $row[10],
            'status' => $row[11],
            'warranty_status' => $row[12],
        ]);
    }
}
