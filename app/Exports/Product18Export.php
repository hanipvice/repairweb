<?php

namespace App\Exports;

use App\Models\Product18;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class Product18Export implements FromView, ShouldAutoSize, WithStyles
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
                'Battery'=>'Battery',
                'Fiber Cleaver'=>'Fiber Cleaver',
                'QR Code'=>'QR Code',
                'PID'=>'PID',
                'Delivery Date'=>'Delivery Date',
                'Warranty Date'=>'Warranty Date',
                'MITRA'=>'MITRA'
            ],
            'title' => 'Product',
            //'data' => Product18::get()
            'data' => Product18::orderBy('sendun.id','asc')
                ->leftjoin('sendun_nama_item', 'sendun.nama_item_id', '=', 'sendun_nama_item.id')
                ->select( 'sendun.id','sendun.Incoming Date','sendun.MERK','sendun_nama_item.nama_item as NAMA ITEM','sendun.Serial Number',
                        'sendun.AC Adapter','sendun.Battery','sendun.Fiber Cleaver','sendun.QR Code','sendun.PID','sendun.Delivery Date',
                        'sendun.Warranty Date','sendun.MITRA')   
                ->get()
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
