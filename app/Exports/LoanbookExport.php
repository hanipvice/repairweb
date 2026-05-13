<?php

namespace App\Exports;

use App\Models\LoanBook;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use DB;

class LoanbookExport implements FromView, ShouldAutoSize, WithStyles
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'id'=> 'Loanbook ID', 
                'MITRA'=>'MITRA',
                'type_unit' => 'Type',
                'Brand'=>'Brand',
                'MERK'=>'MERK',
                'NAMA ITEM'=>'Model',
                'Serial Number'=>'Serial Number',
                'kelengkapan'=>'Kelengkapan',
                'peminjam'=>'Peminjam',
                'peminjam_date'=>'Tgl. Peminjaman',
                'pengirim'=>'PIC Pengirim',
                'kembali_date'=>'Tgl. Dikembalikan',
                'penerima'=>'PIC Penerima',
                'loanstatus'=>'Status'
            ],
            'title' => 'Instrument Demo / Stock Unit (LOAN)',
            /*
            'data' => LoanBook::orderBy('loan_books.id','desc')
                ->leftjoin('loan_statuses', 'loan_books.loan_status_id', '=', 'loan_statuses.id')
                ->leftjoin('allproduct', 'loan_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'loan_books.type_id', '=', 'types.id')
               
                ->select( 'loan_books.loanbook_id as id', 'loan_books.allproduct_id',
                    'allproduct.MITRA', 'types.type_unit', 'allproduct.Brand', 'allproduct.MERK', 'allproduct.NAMA ITEM', 'allproduct.Serial Number', 
                    'loan_books.kelengkapan', 'loan_books.peminjam', 'loan_books.peminjam_date', 'loan_books.pengirim', 'loan_books.kembali_date','loan_books.penerima',
                    'loan_statuses.status as loanstatus', )   
                ->get()
            */
            'data' => DB::select("select l.loanbook_id as id, p.MITRA, p.Brand, p.MERK, p.`NAMA ITEM`, p.`Serial Number`, replace(l.kelengkapan, '<br />', '\n') as kelengkapan,
                                    l.peminjam, l.peminjam_date, l.pengirim, l.kembali_date, l.penerima, t.type_unit, s.status as loanstatus 
                                from loan_books as l inner join allproduct as p on l.allproduct_id = p.id
                                inner join types as t on l.type_id = t.id
                                inner join loan_statuses as s on l.loan_status_id = s.id
                                order by l.loanbook_id desc")
        ]);
    }
    public function styles(Worksheet $sheet)
    {
        $alignment_center = \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER;
        return [
            // Style the first row as bold text.
            1    => ['alignment' => ['horizontal' => $alignment_center]],
            'I' => ['alignment' => ['wrap' => true]],
        ];
    }
}
