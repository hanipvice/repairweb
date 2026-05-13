<?php

namespace App\Http\Controllers;

use App\Models\CheckBook;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ExportController extends Controller
{
  public function exportPdfWorkorder($id)
  {
    $checkbook=CheckBook::with('product')->find($id);
    $workorder=WorkOrder::join('check_books', 'work_orders.checkbook_id', '=', 'check_books.checkbook_id')
    ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
    ->leftjoin('officers as offwo', 'work_orders.prepared_by_id', '=', 'offwo.id')
    ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
    ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
    ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
    ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
    ->select(   'work_orders.*', 'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 
                'check_books.problem_desc', 'check_books.action_plan', 'ws.status as wstatus', 
                'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                'allproduct.Warranty Date as warranty_exp_date', 'work_orders.domestic_shipment_price', 'check_books.check_out_date',
                'work_orders.domestic_shipment_description','work_orders.foreign_shipment_price', 'work_orders.foreign_shipment_description',
                'allproduct.MITRA as customer_name', 'repair_categories.category', 'offwo.staff_name', 'offsales.staff_name as cbstaff_name')
    ->where('check_books.checkbook_id', '=', $id)
    ->first();
    
    $wo_no = ($workorder->wo_no == "" || $workorder->wo_no == null) ? '' : '_'.str_replace("/", "_", $workorder->wo_no);
    $customer_name = ($workorder->customer_name == "" || $workorder->customer_name == null) ? '' : '_'.$workorder->customer_name;
    $brand_name = ($workorder->brand_name == "" || $workorder->brand_name == null) ? '' : '_'.$workorder->brand_name;
    $model = ($workorder->model == "" || $workorder->model == null) ? '' : '_'.$workorder->model;
    $unit_sn = ($workorder->unit_sn == "" || $workorder->unit_sn == null) ? '' : '_'.$workorder->unit_sn;
    $wo_date = ($workorder->wo_date == "" || $workorder->wo_date == null) ? '' : '_'.str_replace("-", " ", $workorder->wo_date);
    $filename = 'WO'.trim($wo_no).trim($customer_name).trim($brand_name).trim($model).trim($unit_sn).trim($wo_date).'.pdf'; 

    $data = [
        'image' => base64_encode(Storage::disk('public')->get('image1.jpg')),
        'dataworkorder'=> $workorder
    ];

    /*
    $image = base64_encode(Storage::disk('public')->get('image1.jpg'));
    $datacheckbook = $checkbook;
    $dataworkorder = $workorder;
    return view('pdf.workorder',compact('image', 'datacheckbook', 'dataworkorder'));
    */

    if(!File::exists('wo/'.$id)) {

      File::makeDirectory('wo/'.$id, $mode = 0755, true, true);    
    }

    $pdf = PDF::loadView('pdf.workorder', $data)//->setOptions(['dpi' => 100, 'defaultFont' => 'arial'])
    ->setPaper('a4')->save('wo/'.$id.'/'.$filename);;
   
   
    //$pdf = PDF::loadView('pdf.workorder', $data)//->setOptions(['dpi' => 100, 'defaultFont' => 'arial'])
    //->setPaper('a4')->save('test/my_stored_file.pdf');;
    return $pdf->stream();

    /*
    Storage::put('public/wo/459/invoice.pdf', $pdf->output());
    if (Storage::exists('public/wo/459/invoice.pdf')) {
      
      $contents = Storage::get('public/image1.jpg');
      dd($contents);

    }
    */
    //dd('test');

    //    return $pdf->download('invoice.pdf');

    //    $content = $pdf->download($filename)->getOriginalContent();
    //    Storage::put('public/bills/bubla.pdf',$content);
    //    return $pdf->download($filename);

  }

  public function exportReceipt($id)
    {
        $checkbook=CheckBook::leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')

        ->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
        ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
        ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
        ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
        ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
        ->select( 'work_orders.wo_no', 'check_books.*', 'ws.status as wstatus', 'offcb.staff_name as receiced_by',
                'offsales.staff_name','allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                'allproduct.Warranty Date as warranty_exp_date', 
                'allproduct.MITRA as customer_name',
                'work_orders.approve_pic_name', 'work_orders.approve_pic_email', 'work_orders.approve_pic_mobile')
        ->where('check_books.checkbook_id', '=', $id)
        ->get()->first();
      //dd($checkbook);
        $data = [
            'image' => base64_encode(Storage::disk('public')->get('image1.jpg')),
            'datacheckbook' => $checkbook
        ];

        $pdf = PDF::loadView('pdf.receipt', $data)
        ->setPaper('legal');
        return $pdf->stream();
    }
}
