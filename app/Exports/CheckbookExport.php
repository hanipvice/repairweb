<?php

namespace App\Exports;

use App\Support\Checkbook\CheckbookQuery;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CheckbookExport implements FromView, ShouldAutoSize, WithStyles
{
    private $filters;

    private $search;

    private $sortKey;

    private $sortDir;

    /**
     * @param mixed $filters masukan mentah dari request; CheckbookQuery::filtered() yang menyaringnya
     */
    public function __construct($filters = [], string $search = '', string $sortKey = 'id', string $sortDir = 'desc')
    {
        $this->filters = $filters;
        $this->search = $search;
        $this->sortKey = $sortKey;
        $this->sortDir = $sortDir;
    }

     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        $query = CheckbookQuery::filtered($this->filters, $this->search);
        CheckbookQuery::sort($query, $this->sortKey, $this->sortDir);

        return view('export', [
            'headers' => [
                'id'=> 'Checkbook ID', 
                'check_in_date'=> 'Check In Date',
                'pstaff_name' => 'Received By',
                'MITRA' => 'Customer Name',
                'type_unit' => 'Type',
                'MERK' => 'Brand',
                'NAMA ITEM' => 'Model',
                'Serial Number' => 'Serial Number',
                'Warranty Date' => 'Warranty Date',
                'wsstatus' => 'Warranty Status',
                'battery_sn' => 'Additional Battery SN',
                'adaptors' => 'Additional Adaptor',
                'others' => 'Others',
                'cbstaff_name' => 'Sales Account',
                'pic_name'=> 'PIC Name',
                'pic_no'=> 'PIC Mobile No',
                'problem_desc'=> 'Problem Description',
                'action_plan'=> 'Action Plan',
                'arccountsplicer'=> 'Arc Count Splicer',
                'category' => 'Repair Category',
                'target_date_completion' => 'Target Date of Completion',
                'date_departure' => 'Date of Departure to Principal',
                'date_arrival' => 'Date of Arrival from Principal',
                'proggress_remark' => 'Progress Remark',
                'actual_date_completion' => 'Actual Date of Completion',
                'check_out_date' => 'Check Out Date',
                'work_order_approved_date' => 'WO Approved Date',
                'crstatus' => 'Repair Status',
                'payment_status' => 'Payment Status',
                'wstatus' => 'WO Status'
            ],
            'title' => 'Checkbook',
            //'data' => CheckBook::with('officer','product','workOrder','repaircat','repairstat')->get()
            'data' => $query
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 'offcb.staff_name as pstaff_name', 'check_books.allproduct_id',
                    'allproduct.MITRA', 'types.type_unit', 'allproduct.MERK', 'allproduct.NAMA ITEM', 'allproduct.Serial Number', 'allproduct.Warranty Date',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.pic_name', 'check_books.pic_no', 'check_books.problem_desc', 'check_books.action_plan','check_books.arccountsplicer',
                    'repair_categories.category', 'check_books.target_date_completion', 'check_books.date_departure', 'check_books.date_arrival', 
                    'check_books.proggress_remark', 'check_books.actual_date_completion', 'check_books.check_out_date', 'check_books.work_order_approved_date',
                    'repair_statuses.id as idstatusr', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 'work_order_statuses.id as idstatus', 'work_order_statuses.status as wstatus',
                    'ws.id as idstatusws', 'ws.status as wsstatus')   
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
