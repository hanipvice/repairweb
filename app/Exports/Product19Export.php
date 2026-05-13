<?php

namespace App\Exports;

use App\Models\Product19;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class Product19Export implements FromView, ShouldAutoSize, WithStyles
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
            //'data' => Product19::get()
            'data' => Product19::orderBy('tumtec.id','asc')
                ->leftjoin('tumtec_nama_item', 'tumtec.nama_item_id', '=', 'tumtec_nama_item.id')
                ->select( 'tumtec.id','tumtec.Incoming Date','tumtec.MERK','tumtec_nama_item.nama_item as NAMA ITEM','tumtec.Serial Number',
                        'tumtec.AC Adapter','tumtec.Battery','tumtec.Fiber Cleaver','tumtec.QR Code','tumtec.PID','tumtec.Delivery Date',
                        'tumtec.Warranty Date','tumtec.MITRA')   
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
