<?php

namespace App\Http\Controllers;

use App\Exports\CheckbookExport;
use App\Models\CheckBook;
use App\Models\Officer;
use App\Models\Position;
use App\Models\Product;
use App\Models\Type;
use App\Models\AllProduct;
use App\Models\RepairCategory;
use App\Models\RepairStatus;
use App\Models\WorkOrder;
use App\Models\WorkOrderStatus;
use App\Models\WarrantyStatus;
use App\Models\PaymentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon ;
use Maatwebsite\Excel\Facades\Excel;
Use DB;

class CheckbookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Menampilkan table checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$listCheckbook=CheckBook::orderby('id')->get();

        return view('checkbook.index');
    }

    /**
     * Menampilkan form menambah checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $positionSales= Position::where('nama_jabatan','=','Sales')->first();
        $listSales = Officer::with('position')->where('position_id','=',$positionSales->id)->get();
        $positionOfficers= Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listOfficers = Officer::with('position')->where('position_id','=',$positionOfficers->id)->get();

        $listRepairCategory = RepairCategory::get();
        $listRepairStatus = RepairStatus::get();
        $listWOStatus = WorkOrderStatus::get();
        $listWStatus = WarrantyStatus::get();
        $listProduct = Product::get();
        $listType = Type::get();
        $listPaymentStatus = PaymentStatus::get();

        return view('checkbook.create',[
            'listOfficers'=>$listOfficers,
            'listSales'=>$listSales,
            'listRepairCategory'=>$listRepairCategory,
            'listRepairStatus'=>$listRepairStatus,
            'listWOStatus'=>$listWOStatus,
            'listWStatus'=>$listWStatus,
            'listProduct'=>$listProduct,
            'listType'=>$listType,
            'listPaymentStatus'=>$listPaymentStatus
        ]);

    }

    public function loadData(Request $request)
    {
    	if ($request->has('q')) {
            $data = AllProduct::select("id", DB::raw("concat(Brand, ' | ', MERK, ' | ', `NAMA ITEM`, ' | ', `Serial Number`) as serialnumber"))
            ->where("Serial Number","LIKE","%{$request->q}%")->take(10)
            ->get();

            return response()->json($data);
    	}
    }

    public function getproductinformation(Request $request)
    {
    	if ($request->ajax()) {
            $idproduct = $request->id;
            $productinfo = getProductInfo($idproduct);

            return json_encode($productinfo);
    	}
    }

    public function getproductinformationdetail(Request $request)
    {
    	if ($request->ajax()) {
            $idproduct = $request->id;
            $idtype = $request->type_id;
            $type = Type::find($idtype);
            $type_unit = "";
            if ($type != null)
            {
                $type_unit = $type->type_unit;
            }
            //dd($type_unit);
            $productinfo = getProductInfoDetail($idproduct, $type_unit);

            return json_encode($productinfo);
    	}
    }

    /**
     * Menangkap data form checkbook dan memasukkan kedalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request);
        /*
        $validated = $request->validate([
            'customer_name'=>'required',
            'pic_name'=>'required',
            'pic_no'=>'required',
            'problem_desc'=>'required',
            'action_plan'=>'required',
            'target_date_completion'=>'required',
            'date_departure'=>'required',
            'date_arrival'=>'required',
            'proggress_remark'=>'required',
            'actual_date_completion'=>'required',
            'check_out_date'=>'required',
            'officer_id'=>'required',
            'product_id'=>'required',
            'repair_category_id'=>'required',
            'repair_status_id'=>'required',
            'payment_status'=>'required'


        ]);
        */
        //dd($request->ajax());
        //if ($request->ajax()) {
            $newcheckbookid=CheckBook::latest('checkbook_id')->first();
            
            $newcheckbook = CheckBook::create([
                'checkbook_id'=>$newcheckbookid->checkbook_id + 1,
                'check_in_date'=> $request->check_in_date,
                'target_date_completion'=> $request->target_date_completion,
                'received_by_id' => $request->received_by_id,
                //'battery_sn' => $request->battery,
                //'adaptors' => $request->adaptor,
                'others' => $request->others,
                'officer_id'=> $request->officer_id,
                'pic_name'=> $request->pic_name,
                'pic_no'=> $request->pic_no,
                'problem_desc'=> $request->problem_desc,
                'action_plan'=> $request->action_plan,
                'arccountsplicer'=>$request->arccountsplicer,
                'repair_category_id'=> $request->repair_category_id,
                'date_departure'=> $request->date_departure,
                'date_arrival'=> $request->date_arrival,
                'proggress_remark'=> $request->proggress_remark,
                'actual_date_completion'=> $request->actual_date_completion,
                'check_out_date'=> $request->check_out_date,
                'work_order_approved_date'=> $request->work_order_approved_date,
                'repair_status_id'=> $request->repair_status_id,
                'payment_status_id'=> $request->payment_status_id,
                'work_order_status_id' => $request->work_order_status_id,
                'warranty_status_id' => $request->warranty_status_id,
                'allproduct_id'=> $request->idAllProduct,
                'type_id'=> $request->type_id
            ]);
            
            if ($request->work_order_status_id <> 5 && $request->work_order_status_id <> 6)
            {
                WorkOrder::create([
                    'checkbook_id' => $newcheckbook->checkbook_id,
                    'payment_status_id'=> $request->payment_status_id,
                ]);
            }
        //}
        return redirect()->route('checkbook');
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
        //$checkbook=CheckBook::leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
        //->where('check_books.checkbook_id', '=', $id)->get()->first();
        
        $checkbook=CheckBook::where('checkbook_id', '=', $id)->get()->first();

        $defaultSelectProduct = AllProduct::select("id", DB::raw("concat(Brand, ' | ', MERK, ' | ', `NAMA ITEM`, ' | ', `Serial Number`) as serialnumber"))
        //$data = AllProduct::select("id", "Serial Number as serialnumber")
        ->where("id","=", $checkbook->allproduct_id)->first();
        //->get();

        //dd($defaultSelectProduct == null);
        $positionOfficers= Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listOfficers = Officer::with('position')->where('position_id','=',$positionOfficers->id)->get();
        $positionSales= Position::where('nama_jabatan','=','Sales')->first();
        $listSales = Officer::with('position')->where('position_id','=',$positionSales->id)->get();

        $listRepairCategory = RepairCategory::get();
        $listRepairStatus = RepairStatus::get();
        $listWOStatus = WorkOrderStatus::get();
        $listWStatus = WarrantyStatus::get();
        $listPaymentStatus = PaymentStatus::get();
        $listProduct = Product::get();
        $listType = Type::get();
        
        return view('checkbook.edit',[
            'datacheckbook'=>$checkbook,
            'listOfficers'=>$listOfficers,
            'listSales'=>$listSales,
            'listRepairCategory'=>$listRepairCategory,
            'listRepairStatus'=>$listRepairStatus,
            'listWOStatus'=>$listWOStatus,
            'listWStatus'=>$listWStatus,
            'listPaymentStatus'=>$listPaymentStatus,
            'listProduct'=>$listProduct,
            'listProduct'=>$listProduct,
            'listType'=>$listType,
            'defaultSelectProduct'=>$defaultSelectProduct
        ]);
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
        $checkbook=CheckBook::where('checkbook_id', '=', $id)->get()->first();        
        $checkbook->check_in_date=$request->check_in_date;
        $checkbook->target_date_completion=$request->target_date_completion;
        $checkbook->received_by_id=$request->received_by_id;
        //$checkbook->battery_sn=$request->battery;
        //$checkbook->adaptors=$request->adaptor;
        $checkbook->others=$request->others;
        $checkbook->officer_id=$request->officer_id;
        $checkbook->pic_name=$request->pic_name;
        $checkbook->pic_no=$request->pic_no;
        $checkbook->problem_desc=$request->problem_desc;
        $checkbook->action_plan=$request->action_plan;
        $checkbook->arccountsplicer=$request->arccountsplicer;
        $checkbook->repair_category_id=$request->repair_category_id;
        $checkbook->date_departure=$request->date_departure;
        $checkbook->date_arrival=$request->date_arrival;
        $checkbook->proggress_remark=$request->proggress_remark;
        $checkbook->actual_date_completion=$request->actual_date_completion;
        $checkbook->check_out_date=$request->check_out_date;
        $checkbook->work_order_approved_date=$request->work_order_approved_date;
        $checkbook->repair_status_id=$request->repair_status_id;
        $checkbook->payment_status_id=$request->payment_status_id;
        $checkbook->work_order_status_id=$request->work_order_status_id;
        $checkbook->warranty_status_id=$request->warranty_status_id;
        $checkbook->allproduct_id=$request->idAllProduct;
        $checkbook->type_id=$request->type_id;
        $checkbook->save();

        $checkbook = CheckBook::all()->where('checkbook_id', '=', $id)->first();
        $checkbookupdate['work_order_status_id'] = $request->work_order_status_id;
        $checkbookupdate['updated_at'] = Carbon::now()->toDateTimeString();
        $checkbook->update($checkbookupdate);

        
        if ($request->work_order_status_id <> 5 && $request->work_order_status_id <> 6)
        {
            $workorder=WorkOrder::where('checkbook_id', '=', $checkbook->checkbook_id)->count();
            if ($workorder == 0)
            {
                WorkOrder::create([
                    'checkbook_id' => $checkbook->checkbook_id,
                    'payment_status_id'=> $request->payment_status_id,
                ]);
            }
            else
            {
                $workorder = WorkOrder::all()->where('checkbook_id', '=', $id)->first();
                $workorderupdate['payment_status_id'] = $request->payment_status_id;
                $workorderupdate['updated_at'] = Carbon::now()->toDateTimeString();
                $workorder->update($workorderupdate);
            }
        }
        

        return redirect()->route('checkbook');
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
        //dd($id);
        $checkbook = CheckBook::where('checkbook_id', '=', $id)->delete();
        $wo=WorkOrder::where('checkbook_id', '=', $id)->delete();
        //if($wo != null)
        //{
        //    WorkOrder::where('checkbook_id', '=', $id)->delete();
        //}

        return redirect()->route('checkbook');
    }

    public function export()
    {
        return Excel::download(new CheckbookExport, 'Checkbook.xlsx');
    }

    public function checkbooklist(Request $request)
    {
        //dd($request->all());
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

            $wostatus = WorkOrderStatus::all();
            $wsstatus = WarrantyStatus::all();
            $crstatus = RepairStatus::all();

            // Total records             
            $totalRecords = CheckBook::select('count(*) as allcount')->count(); 
            $totalRecordswithFilter =  CheckBook::select('count(*) as allcount')
                ->leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')

                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                /*
                ->leftjoin('product', 'check_books.product_id', '=', 'product.id')
                ->leftjoin('customer_names', 'product.customer_id', '=', 'customer_names.id')
                ->leftjoin('models', 'product.model_id', '=', 'models.id')
                ->leftjoin('brands', 'product.brand_id', '=', 'brands.id')
                ->leftjoin('types', 'product.type_id', '=', 'types.id')
                */
                ->where('check_books.checkbook_id', 'like', '%'.$searchValue .'%')
                ->orwhere('check_books.check_in_date', 'like', '%'.$searchValue .'%') 
                ->orwhere('allproduct.MITRA', 'like', '%'.$searchValue .'%') 
                ->orwhere('allproduct.Serial Number', 'like', '%'.$searchValue .'%') 
                ->orwhere('offcb.staff_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('ws.status', 'like', '%'.$searchValue .'%')
                
                ->orwhere('check_books.battery_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.adaptors', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.others', 'like', '%'.$searchValue .'%') 
                ->orwhere('offsales.staff_name', 'like', '%'.$searchValue .'%') 

                ->orwhere('check_books.pic_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.pic_no', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.problem_desc', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.action_plan', 'like', '%'.$searchValue .'%')
                ->orwhere('check_books.arccountsplicer', 'like', '%'.$searchValue .'%')
                ->orwhere('repair_categories.category', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.target_date_completion', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.date_departure', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.date_arrival', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.proggress_remark', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.actual_date_completion', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.check_out_date', 'like', '%'.$searchValue .'%')
                ->orwhere('repair_statuses.status', 'like', '%'.$searchValue .'%') 
                ->orwhere('payment_statuses.status', 'like', '%'.$searchValue .'%')
                ->orwhere('work_order_statuses.status', 'like', '%'.$searchValue .'%')  
                /*
                ->orwhere('brands.brand_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('types.type_unit', 'like', '%'.$searchValue .'%') 
                ->orwhere('models.model_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.unit_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.warranty_exp_date', 'like', '%'.$searchValue .'%')                 
                ->orwhere('customer_names.customer_name', 'like', '%'.$searchValue .'%')
                */
                ->count();

            $records  =  CheckBook::orderBy($columnName,$columnSortOrder)
                ->leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')

                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                /*
                ->leftjoin('product', 'check_books.product_id', '=', 'product.id')
                ->leftjoin('customer_names', 'product.customer_id', '=', 'customer_names.id')
                ->leftjoin('models', 'product.model_id', '=', 'models.id')
                ->leftjoin('brands', 'product.brand_id', '=', 'brands.id')
                ->leftjoin('types', 'product.type_id', '=', 'types.id')
                */
                ->where('check_books.checkbook_id', 'like', '%'.$searchValue .'%')
                ->orwhere('check_books.check_in_date', 'like', '%'.$searchValue .'%') 
                ->orwhere('allproduct.MITRA', 'like', '%'.$searchValue .'%') 
                ->orwhere('allproduct.Serial Number', 'like', '%'.$searchValue .'%') 
                ->orwhere('offcb.staff_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('ws.status', 'like', '%'.$searchValue .'%')
                

                ->orwhere('check_books.battery_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.adaptors', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.others', 'like', '%'.$searchValue .'%') 
                ->orwhere('offsales.staff_name', 'like', '%'.$searchValue .'%') 

                ->orwhere('check_books.pic_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.pic_no', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.problem_desc', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.action_plan', 'like', '%'.$searchValue .'%')
                ->orwhere('check_books.arccountsplicer', 'like', '%'.$searchValue .'%')
                ->orwhere('repair_categories.category', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.target_date_completion', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.date_departure', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.date_arrival', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.proggress_remark', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.actual_date_completion', 'like', '%'.$searchValue .'%') 
                ->orwhere('check_books.check_out_date', 'like', '%'.$searchValue .'%')
                ->orwhere('repair_statuses.status', 'like', '%'.$searchValue .'%') 
                ->orwhere('payment_statuses.status', 'like', '%'.$searchValue .'%')
                ->orwhere('work_order_statuses.status', 'like', '%'.$searchValue .'%') 

                /*
                ->orwhere('brands.brand_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('types.type_unit', 'like', '%'.$searchValue .'%') 
                ->orwhere('models.model_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.unit_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.warranty_exp_date', 'like', '%'.$searchValue .'%')                 
                ->orwhere('customer_names.customer_name', 'like', '%'.$searchValue .'%')
                */
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 'offcb.staff_name as pstaff_name', 'check_books.allproduct_id', 'check_books.type_id', 
                    //'brands.brand_name', 'types.type_unit', 'models.model_name as model', 'product.unit_sn', 'product.warranty_exp_date',  'customer_names.customer_name',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.pic_name', 'check_books.pic_no', 'check_books.problem_desc', 'check_books.action_plan','check_books.arccountsplicer',
                    'repair_categories.category', 'check_books.target_date_completion', 'check_books.date_departure', 'check_books.date_arrival', 
                    'check_books.proggress_remark', 'check_books.actual_date_completion', 'check_books.check_out_date','check_books.work_order_approved_date',
                    'repair_statuses.id as idstatusr', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 
                    'work_order_statuses.id as idstatus', 'work_order_statuses.status as wstatus',
                    'ws.id as idstatusws', 'ws.status as wsstatus', 'allproduct.MITRA as mitra', 'allproduct.Serial Number as serialnumber')   
                ->skip($start) 
                ->take($rowperpage)  
                ->get();

            $data_arr = array(); 
            $sno = $start+1; 
            
            $isViewer = \Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isViewer();
            $dropdownClass = $isViewer ? '' : 'dropdown-toggle';
            $dropdownAttr = $isViewer ? 'style="pointer-events: none;"' : 'data-toggle="dropdown" aria-expanded="false"';
            $actionDisabledClass = $isViewer ? 'disabled' : '';
            $actionDisabledStyle = $isViewer ? 'pointer-events: none; opacity: 0.6;' : '';

            foreach($records as $record){
                $id = $record->id;
                $check_in_date = $record->check_in_date;
                $mitra = $record->mitra;
                $pstaff_name = $record->pstaff_name;
                $allproduct_id = $record->allproduct_id;
                $type_id = $record->type_id;
                $serialnumber = $record->serialnumber;

                //$brand_name = $record->brand_name;
                //$type_unit = $record->type_unit;
                //$model = $record->model;
                //$unit_sn = $record->unit_sn;
                //$warranty_exp_date = $record->warranty_exp_date;
                //$pwstatus = $record->pwstatus;
                //$customer_name = $record->customer_name;
               
                //$battery_sn = $record->battery_sn;
                //$adaptors = $record->adaptors;
                $others = $record->others;
                $cbstaff_name = $record->cbstaff_name;
                $pic_name = $record->pic_name;
                $pic_no = $record->pic_no;
                $problem_desc = $record->problem_desc;
                $action_plan = $record->action_plan;
                $arccountsplicer = $record->arccountsplicer;
                $category = $record->category;
                $target_date_completion = $record->target_date_completion;
                $date_departure = $record->date_departure;
                $date_arrival = $record->date_arrival;
                $proggress_remark = $record->proggress_remark;
                $actual_date_completion = $record->actual_date_completion;
                $check_out_date = $record->check_out_date;
                $work_order_approved_date = $record->work_order_approved_date;
                $payment_status = $record->payment_status;
                
                $repairstatuslist = "";
                foreach ($crstatus as $status)
                {
                    $repairstatuslist = $repairstatuslist.'<a style="background-color:'.$status->background_color.'; color: '.$status->color.';" class="repairstatusclicked dropdown-item" data-backcolor="'.$status->background_color.'" data-color="'.$status->color.'" data-idcheckbook="'.$id.'" data-idstatus="'.$status->id .'" href="#">'. $status->status .'</a>';
                }

                $wostatuslist = "";
                foreach ($wostatus as $status)
                {
                    $wostatuslist = $wostatuslist.'<a class="wostatusclicked dropdown-item" data-idcheckbook="'.$id.'" data-idstatus="'.$status->id .'" href="#">'. $status->status .'</a>';
                }

                $wsstatuslist = "";
                foreach ($wsstatus as $status)
                {
                    $wsstatuslist = $wsstatuslist.'<a class="wsstatusclicked dropdown-item" data-idcheckbook="'.$id.'" data-idstatus="'.$status->id .'" href="#">'. $status->status .'</a>';
                }

                $data_arr[] = array( 
                    
                    "id" => $id,
                    "check_in_date" => $check_in_date,
                    "mitra" => $mitra,
                    "pstaff_name" => $pstaff_name,
                    "allproduct_id" => $allproduct_id,
                    "type_id" => $type_id,
                    "serialnumber" => $serialnumber,

                    //"brand_name" => $brand_name,
                    //"type_unit" => $type_unit,
                    //"model" => $model,
                    //"unit_sn" => $unit_sn,
                    //"warranty_exp_date" => $warranty_exp_date,
                    //"pwstatus" => $pwstatus,
                    //"customer_name" => $customer_name,
                    
                    //"battery_sn" => $battery_sn,
                    //"adaptors" => $adaptors,
                    "others" => $others,
                    "cbstaff_name" => $cbstaff_name,
                    "pic_name" => $pic_name,
                    "pic_no" => $pic_no,
                    "problem_desc" => $problem_desc,
                    "action_plan" => $action_plan,
                    "arccountsplicer" => $arccountsplicer,
                    "category" => $category,
                    "target_date_completion" => $target_date_completion,
                    "date_departure" => $date_departure,
                    "date_arrival" => $date_arrival,
                    "proggress_remark" => $proggress_remark,
                    "actual_date_completion" => $actual_date_completion,
                    "check_out_date" => $check_out_date,
                    "work_order_approved_date" => $work_order_approved_date,
                    "Repairstatus" => '<td class="yahoo">
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:'.$record->backcolor.';
                                        border: 1px solid #ccc;
                                        color: '.$record->color.'; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown'.$id.' btn btn-white btn-sm btn-rounded '.$dropdownClass.'" data-idstatus="'.$record->idstatusr.'" '.$dropdownAttr.'>'.$record->crstatus.'</a>
                                        <div class="dropdown-menu">'.$repairstatuslist.'
                                        </div>
                                    </div>
                                </td>',                     
                    "payment_status" => $payment_status,
                    "WOStatus" => '<td style="width:100%;">
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: '.$record->backcolor.';
                                        border: 1px solid #ccc;
                                        color: '.$record->color.'; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown'.$id.' btn btn-white btn-sm btn-rounded '.$dropdownClass.'" data-idstatus="'.$record->idstatus.'" '.$dropdownAttr.'>'.$record->wstatus.'</a>
                                        <div class="dropdown-menu">'.$wostatuslist.'
                                        </div>
                                    </div>
                                </td>',                                                               
                    "Action" => '<td class="row">'.
                                    '<a class="deleteclicked btn btn-danger '.$actionDisabledClass.'" style="'.$actionDisabledStyle.'" href="#"  onclick="conformdelete('.$id.')"><i class="fas fa-trash-alt"></i></a>'.
                                    '<form id="formdelete'.$id.'" action="'.route('checkbook.destroy', $id).'" method="POST"
                                        class="mr-2">
                                        <input type="hidden" name="_token" value="'.csrf_token().
                                        '"><input type="hidden" name="_method" value="DELETE">'.   
                                    '</form>                    
                                    <a class="btn btn-warning mr-1 '.$actionDisabledClass.'" style="display: initial !important; '.$actionDisabledStyle.'" href="'.route('checkbook.edit', $id).'">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>',
                    "WSStatus" => '<td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown'.$id.' btn btn-white btn-sm btn-rounded '.$dropdownClass.'" data-idstatus="'.$record->idstatusws.'" '.$dropdownAttr.'>'.$record->wsstatus.'</a>
                                    <div class="dropdown-menu">'.$wsstatuslist.'
                                    </div>
                                </div>
                            </td>', 
                    "Export" => '<td>
                                    <div class="btn-group">
                                        <a target="_blank" href="'.route('pdf.receipt', $id).'" class=" btn btn-info fas fa-file-pdf">
                                             &nbspReceipt  
                                        </a>
                                    </div>
                                </td>'                  
                );     
                
                $sno++;
            }             

            $response = array( 
                "start" => intval($start), 
                "draw" => intval($draw), 
                "iTotalRecords" => $totalRecords, 
                "iTotalDisplayRecords" => $totalRecordswithFilter, 
                "aaData" => $data_arr 
            );  

            return json_encode($response);
        }     
    }   

    public function updatecheckbookwostatus(Request $request)
    {        
        //dd($request);
        $checkbook = CheckBook::all()->where('checkbook_id', '=', $request->idcheckbook)->first();
        $checkbookupdate['work_order_status_id'] = $request->idstatus;
        $checkbookupdate['updated_at'] = Carbon::now()->toDateTimeString();

        $checkbook->update($checkbookupdate);

        if ($request->idstatus <> 5 && $request->idstatus <> 6)
        {
            $workorder=WorkOrder::where('checkbook_id', '=', $checkbook->checkbook_id)->count();
            if ($workorder == 0)
            {
                WorkOrder::create([
                    'checkbook_id' => $checkbook->checkbook_id
                ]);
            }
        }

        return $checkbook->checkbook_id;
    } 

    public function updatecheckbookwsstatus(Request $request)
    {        
        //dd($request);
        $checkbook = CheckBook::all()->where('checkbook_id', '=', $request->idcheckbook)->first();
        $checkbookupdate['warranty_status_id'] = $request->idstatus;
        $checkbookupdate['updated_at'] = Carbon::now()->toDateTimeString();

        $checkbook->update($checkbookupdate);
        return $checkbook->checkbook_id;
    } 

    public function updatecheckbookrepairstatus(Request $request)
    {        
        //dd($request);
        $checkbook = CheckBook::all()->where('checkbook_id', '=', $request->idcheckbook)->first();
        $checkbookupdate['repair_status_id'] = $request->idstatus;
        $checkbookupdate['updated_at'] = Carbon::now()->toDateTimeString();

        $checkbook->update($checkbookupdate);
        return $checkbook->checkbook_id;
    } 
}
