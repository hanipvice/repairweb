<?php

namespace App\Exports;

use App\Models\Product5;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class Product5Export implements FromView, ShouldAutoSize, WithStyles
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
                'AC Adapter'=>'AC Adapter',
                'Battery BU-16'=>'Battery BU-16',
                'Fiber Cleaver FC-6RS'=>'Fiber Cleaver FC-6RS',
                'QR Code'=>'QR Code',
                'PID'=>'PID',
                'Delivery Date'=>'Delivery Date',
                'Warranty Date'=>'Warranty Date',
                'MITRA'=>'MITRA'
            ],
            'title' => 'Product',
            'data' => Product5::get()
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
