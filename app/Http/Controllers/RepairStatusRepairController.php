<?php

namespace App\Http\Controllers;

use App\Models\CheckBook;
use Illuminate\Http\Request;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;
use Auth;

class RepairStatusRepairController extends Controller
{
    /**
     * Menampilkan table checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //if (Auth::user()->email != 'faudrial.aryan@telemedia.id' && Auth::user()->email != 'bagas@telemedia.id' && Auth::user()->email != 'andy.gustian@telemedia.id' && Auth::user()->email != 'moektie@gmail.com' && Auth::user()->email != 'anita.putri@telemedia.id' && Auth::user()->email != 'rizky.maulana@telemedia.id')
        //{
        //    Auth::logout();
        //    return redirect()->route('login');
        //}

        $totalRecords =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->count();

        $records  =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 
                    'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                    'work_orders.wo_no','work_orders.wo_date','work_orders.invoice_number',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.problem_desc', 'check_books.action_plan',
                    'check_books.target_date_completion', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 'work_order_statuses.status as wstatus',
                    'ws.status as wsstatus', 'allproduct.MITRA as mitra')   
                //->take(5)  
                ->get();

        return view('repairstatusreport.index',[            
            'records'=>$records,
            "totalRecords" => $totalRecords
        ]);
    }

    public function repairprint()
    {
        $totalRecords =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->count();

        $records  =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 
                    'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                    'work_orders.wo_no','work_orders.wo_date','work_orders.invoice_number',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.problem_desc', 'check_books.action_plan',
                    'check_books.target_date_completion', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 'work_order_statuses.status as wstatus',
                    'ws.status as wsstatus', 'allproduct.MITRA as mitra')   
                //->take(5)  
                ->get();

        return view('repairstatusreport.repairprint',[            
            'records'=>$records,
            "totalRecords" => $totalRecords
        ]);
    }

    /**
     * Menampilkan form menambah checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
     
    }

    /**
     * Menangkap data form checkbook dan memasukkan kedalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
    }

    /**
     * Menampilkan satu data yang lebih detail.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Menampilkan form edit untuk satu data checkbook.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
    }

    /**
     * Menerima data dari form edit dan mengupdate data di database sesuai dengan ID yang diterima.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
    }


    /**
     * Menghapus data sesuai dengan ID yang diberikan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function repairstatusreportlist(Request $request)
    {
        if ($request->ajax()) {
            ## Read value
            $draw = $request->get('draw');
            $start = $request->get("start");
            $rowperpage = $request->get("length"); // Rows display per page

            $columnIndex_arr = $request->get('order');
            $columnName_arr = $request->get('columns');
            $order_arr = $request->get('order');
            $search_arr = $request->get('search');

            $columnIndex = $columnIndex_arr[0]['column']; // Column index
            $columnName = $columnName_arr[$columnIndex]['data']; // Column name
            $columnSortOrder = $order_arr[0]['dir']; // asc or desc
            $searchValue = $search_arr['value']; // Search value
            
            $totalRecords =  CheckBook::
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->count();
                
            $records  =  CheckBook::orderBy($columnName,$columnSortOrder)  
                ->leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 
                    'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                    'work_orders.wo_no','work_orders.wo_date','work_orders.invoice_number',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.problem_desc', 'check_books.action_plan',
                    'check_books.target_date_completion', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 'work_order_statuses.status as wstatus',
                    'ws.status as wsstatus', 'allproduct.MITRA as mitra')   
                //->take(5)  
                ->get();

            $data_arr = array(); 
            foreach($records as $record){
                $id = $record->id;
                $type_unit = $record->type_unit;
                $brand_name = $record->brand_name;
                $model = $record->model;
                $unit_sn = $record->unit_sn;
                $mitra = $record->mitra;
                $cbstaff_name = $record->cbstaff_name;
                $problem_desc = $record->problem_desc;
                $action_plan = $record->action_plan;
                $target_date_completion = $record->target_date_completion;
                $crstatus = $record->crstatus;
                $wstatus = $record->wstatus;
                $wo_no = $record->wo_no;
                $wo_date = $record->wo_date;
                $invoice_number = $record->invoice_number;
                $backcolor = $record->backcolor;
                $color = $record->color;
                $payment_status = $record->payment_status;

                $data_arr[] = array(                     
                    "id" => $id,
                    "type_unit" => $type_unit,
                    "brand_name" => $brand_name,
                    "model" => $model,
                    "unit_sn" => $unit_sn,
                    "mitra" => $mitra,
                    "cbstaff_name" => $cbstaff_name,
                    "problem_desc" => $problem_desc,
                    "action_plan" => $action_plan,
                    "target_date_completion" => $target_date_completion,
                    //"crstatus" => $crstatus,
                    "RepairStatus" => '<td style="background-color:'.$backcolor.'; color: '.$color.';">
                                        '.$crstatus.'
                                    </td>',   
                    "wstatus" => $wstatus,
                    "wo_no" => $wo_no,
                    "wo_date" => $wo_date,
                    "invoice_number" => $invoice_number,
                    "backcolor" => $backcolor,
                    "color" => $color,         
                    "payment_status" => $payment_status
                );     
            }             

            $response = array( 
                "aaData" => $data_arr,
                 "totalRecords" => $totalRecords
            );  

            return json_encode($response);
        }     
    }   

    public function sendrepairstatusemail(Request $request)
    {        
        //dd($request);
        //$testing = "yahoo sfsdf sdf sdsf";
        $details = [
            'toemail' => $request->toemail,
            'ccemail' => $request->ccemail,
            'subjectemail' => $request->subjectemail,
            'bodyemail' => $request->bodyemail
        ];
   
        Mail::send(new \App\Mail\SendMail($details));
      
        return 200;
    } 
}
