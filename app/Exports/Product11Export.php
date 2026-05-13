<?php

namespace App\Exports;

use App\Models\Product11;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class Product11Export implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'id'=>'ID',
                'Incoming Date'=>'Incoming Date',
                'MERK'=>'MERK',
                'NAMA ITEM'=>'NAMA ITEM',
                'Serial Number'=>'Serial Number',
                'Module'=>'Module',
                'SN Module / Switch (OSU)'=>'SN Module / Switch (OSU)',
                'PID'=>'PID',
                'Delivery Date'=>'Delivery Date',
                'Warranty Date'=>'Warranty Date',
                'MITRA'=>'MITRA'
            ],
            'title' => 'Product',
            'data' => Product11::get()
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
