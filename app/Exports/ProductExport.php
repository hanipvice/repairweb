<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class ProductExport implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'unit_sn'=>'Unit SN',
                'battery_sn'=>'Battery SN',
                'adaptors'=>'Adaptors',
                'model'=>'Model',
                'warranty_exp_date'=>'Warranty Exp Date',
                'others'=>'Others',
                'check_in_date'=>'Check In Date',
                'officer.staff_name'=>'Recieved By',
                'brand.brand_name'=>'Brand',
                'type.type_unit'=>'Type',
                'status'=>'Status',
                'warrantystatus.status'=>'Warranty Status',
            ],
            'title' => 'Product',
            'data' => Product::with('officer','warrantystatus','brand','type')->get()
        ]);
    }
    public function styles(Worksheet $sheet)
    {
        $alignment_center = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
        return [
            // Style the first row as bold text.
            1    => ['alignment' => ['horizontal' => $alignment_center]],
        ];
    }
}
