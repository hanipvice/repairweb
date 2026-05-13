<?php

namespace App\Exports;

use App\Models\WorkOrder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkOrderExport implements FromView, ShouldAutoSize, WithStyles
{
     /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): View
    {
        return view('export', [
            'headers' => [
                'checkbook_id'=> 'Checkbook ID',
                'wo_no'=> 'WO No',
                'wo_date'=> 'WO Date',
                'company_address'=> 'Company Address',
                'service_price'=> 'Service Price',
                'total_parts_price'=> 'Total Parts Price',
                'shipment_address'=> 'Shipment Address',
                'shipment_price'=> 'Shipment Price',
                'insurance_price'=> 'Insurance Price',
                'packing_price'=> 'Packing Price',
                'grand_total'=> 'Grand Total',
                'prepared_by'=> 'Prepared By',
                'shipment_type'=> 'Shipment Type',
                'wstatus'=> 'WO Status',
                'approve_pic_name'=> 'Approved PIC Name',
                'approve_pic_email'=> 'Approved PIC Email',
                'approve_pic_mobile'=> 'Approved PIC Mobile',
                //'invoice_status'=> 'Invoice Status',
                //'invoice_number'=> 'Invoice Number',
            ],
            'title' => 'Work Order',
            //'data' => WorkOrder::with('officer','workorderstatus')->get()

            'data' => WorkOrder::orderBy('work_orders.id','desc')
                ->join('check_books', 'work_orders.checkbook_id', '=', 'check_books.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                //->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
                //->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                //->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
                //->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                //->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                //->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                //->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                //->leftjoin('types', 'check_books.type_id', '=', 'types.id')
            
                ->select( 'work_orders.*', 'work_order_statuses.status as wstatus')   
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
