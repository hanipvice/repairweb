<?php

namespace App\Exports;

use App\Models\AllProduct;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use DB;

class LoanDataExport implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'Incoming Date'=>'Incoming Date',
                'MERK'=>'MERK / Brand',
                'NAMA ITEM'=>'Model',
                'Serial Number'=>'Serial Number',
                'Warranty Date'=>'Warranty Date',
                'MITRA'=>'MITRA'
            ],
            'title' => 'Loan Data',

            'data' => DB::select("SELECT (@row_number := @row_number + 1) AS rnk, id, 
                        case when a.idbrand = 1 then (select `Incoming Date` from `jw fiber ranger` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 2 then (select `Incoming Date` from `jetfiber` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 3 then (select `Incoming Date` from `t-400s` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 4 then (select `Incoming Date` from `z2c` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 5 then (select `Incoming Date` from `t-82c` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 6 then (select `Incoming Date` from `z1c` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 7 then (select `Incoming Date` from `t-81c` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 8 then (select `Incoming Date` from `smartotdr` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 9 then (select `Incoming Date` from `mts-series` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 10 then ''
                        when a.idbrand = 11 then (select `Incoming Date` from `otu-8k & 5k` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 12 then (select `Incoming Date` from `lgx_box` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 13 then (select `Incoming Date` from `mts-5800` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 14 then (select `Incoming Date` from `dsp-360` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 15 then (select `Incoming Date` from `onx-630` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 16 then (select `Incoming Date` from `olp-ls dkk` where `Serial Number` = a.`Serial Number`)
                        when a.idbrand = 17 then ''
                    else '' end as `Incoming Date`,
            
                MITRA, MERK, `NAMA ITEM`, `Serial Number`, `Warranty Date`
                FROM allproduct as a,
                (SELECT @row_number := 0) AS x
                where mitra like '%telemedia%' or mitra like '%demo%'  or mitra like '%pinjam%' or mitra like '%viavi%'
                ORDER BY `Serial Number`, MERK")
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
