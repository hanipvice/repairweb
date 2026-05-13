<?php

namespace App\Exports;

use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BrandExport implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'brand_name' => 'Brand Name',
            ],
            'title' => 'Brand',
            'data' => Brand::all()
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
