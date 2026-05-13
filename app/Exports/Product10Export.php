<?php

namespace App\Exports;

use App\Models\Product10;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class Product10Export implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'id'=>'ID',
                'Type'=>'Type',
                'Wavelenght'=>'Wavelenght',
                'Vendor'=>'Vendor',
                'SN'=>'SN',
                'PID'=>'PID',
                'Delivery Date'=>'Delivery Date',
                'Warranty Date'=>'Warranty Date',
                'MITRA'=>'MITRA'
            ],
            'title' => 'Product',
            'data' => Product10::get()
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
