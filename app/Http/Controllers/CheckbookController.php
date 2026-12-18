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
        $repairStatuses = RepairStatus::orderBy('id')->get();

        return view('checkbook.index', compact('repairStatuses'));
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
        if (! $request->ajax()) {
            return response()->json(['message' => 'Invalid request'], 400);
        }

        $draw = intval($request->get('draw', 1));
        $start = max(0, intval($request->get('start', 0)));
        $rowperpage = max(1, min(100, intval($request->get('length', 25))));

        $orderArr = $request->get('order', []);
        $columnNameArr = $request->get('columns', []);
        $columnIndex = isset($orderArr[0]['column']) ? intval($orderArr[0]['column']) : 1;
        $columnKey = $columnNameArr[$columnIndex]['data'] ?? 'id';
        $columnSortOrder = strtolower($orderArr[0]['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $searchArr = $request->get('search', []);
        $searchValue = trim((string) ($searchArr['value'] ?? ''));

        $wostatus = WorkOrderStatus::all();
        $wsstatus = WarrantyStatus::all();
        $crstatus = RepairStatus::all();

        $totalRecords = CheckBook::count();

        $query = $this->buildCheckbookListQuery($request, $searchValue);
        $totalRecordswithFilter = (clone $query)->count();

        $this->applyCheckbookSorting($query, $columnKey, $columnSortOrder);

        $records = $query
            ->select(
                'check_books.checkbook_id as id',
                'check_books.check_in_date',
                'offcb.staff_name as pstaff_name',
                'check_books.allproduct_id',
                'check_books.type_id',
                'check_books.battery_sn',
                'check_books.adaptors',
                'check_books.others',
                'offsales.staff_name as cbstaff_name',
                'check_books.pic_name',
                'check_books.pic_no',
                'check_books.problem_desc',
                'check_books.action_plan',
                'check_books.arccountsplicer',
                'repair_categories.category',
                'check_books.target_date_completion',
                'check_books.date_departure',
                'check_books.date_arrival',
                'check_books.proggress_remark',
                'check_books.actual_date_completion',
                'check_books.check_out_date',
                'check_books.work_order_approved_date',
                'repair_statuses.id as idstatusr',
                'repair_statuses.status as crstatus',
                'repair_statuses.background_color as backcolor',
                'repair_statuses.color as color',
                'payment_statuses.status as payment_status',
                'work_order_statuses.id as idstatus',
                'work_order_statuses.status as wstatus',
                'ws.id as idstatusws',
                'ws.status as wsstatus',
                'allproduct.MITRA as mitra',
                'allproduct.Serial Number as serialnumber'
            )
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = [];
        $readOnly = \Illuminate\Support\Facades\Auth::check() && ! \Illuminate\Support\Facades\Auth::user()->canModifyData();
        $dropdownClass = $readOnly ? '' : 'dropdown-toggle';
        $dropdownAttr = $readOnly ? 'style="pointer-events: none;"' : 'data-toggle="dropdown" aria-expanded="false"';
        $actionDisabledClass = $readOnly ? 'disabled' : '';
        $actionDisabledStyle = $readOnly ? 'pointer-events: none; opacity: 0.6;' : '';

        foreach ($records as $record) {
            $id = $record->id;

            $repairstatuslist = '';
            foreach ($crstatus as $status) {
                $repairstatuslist .= '<a style="background-color:' . $status->background_color . '; color: ' . $status->color . ';" class="repairstatusclicked dropdown-item" data-backcolor="' . $status->background_color . '" data-color="' . $status->color . '" data-idcheckbook="' . $id . '" data-idstatus="' . $status->id . '" href="#">' . $status->status . '</a>';
            }

            $wostatuslist = '';
            foreach ($wostatus as $status) {
                $wostatuslist .= '<a class="wostatusclicked dropdown-item" data-idcheckbook="' . $id . '" data-idstatus="' . $status->id . '" href="#">' . $status->status . '</a>';
            }

            $wsstatuslist = '';
            foreach ($wsstatus as $status) {
                $wsstatuslist .= '<a class="wsstatusclicked dropdown-item" data-idcheckbook="' . $id . '" data-idstatus="' . $status->id . '" href="#">' . $status->status . '</a>';
            }

            $data_arr[] = [
                'id' => $id,
                'check_in_date' => $record->check_in_date,
                'mitra' => $record->mitra,
                'pstaff_name' => $record->pstaff_name,
                'allproduct_id' => $record->allproduct_id,
                'type_id' => $record->type_id,
                'serialnumber' => $record->serialnumber,
                'others' => $record->others,
                'cbstaff_name' => $record->cbstaff_name,
                'pic_name' => $record->pic_name,
                'pic_no' => $record->pic_no,
                'problem_desc' => $record->problem_desc,
                'action_plan' => $record->action_plan,
                'arccountsplicer' => $record->arccountsplicer,
                'category' => $record->category,
                'target_date_completion' => $record->target_date_completion,
                'date_departure' => $record->date_departure,
                'date_arrival' => $record->date_arrival,
                'proggress_remark' => $record->proggress_remark,
                'actual_date_completion' => $record->actual_date_completion,
                'check_out_date' => $record->check_out_date,
                'work_order_approved_date' => $record->work_order_approved_date,
                'Repairstatus' => '<td class="yahoo">
                                <div id="repairstatusdropdown" class="dropdown">
                                    <a href="" style="background-color:' . $record->backcolor . ';
                                    border: 1px solid #ccc;
                                    color: ' . $record->color . '; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuerepairstatusdropdown' . $id . ' btn btn-white btn-sm btn-rounded ' . $dropdownClass . '" data-idstatus="' . $record->idstatusr . '" ' . $dropdownAttr . '>' . $record->crstatus . '</a>
                                    <div class="dropdown-menu">' . $repairstatuslist . '
                                    </div>
                                </div>
                            </td>',
                'payment_status' => $record->payment_status,
                'WOStatus' => '<td style="width:100%;">
                                <div id="wostatusdropdown" class="dropdown">
                                    <a href="" style="background-color: ' . $record->backcolor . ';
                                    border: 1px solid #ccc;
                                    color: ' . $record->color . '; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewostatusdropdown' . $id . ' btn btn-white btn-sm btn-rounded ' . $dropdownClass . '" data-idstatus="' . $record->idstatus . '" ' . $dropdownAttr . '>' . $record->wstatus . '</a>
                                    <div class="dropdown-menu">' . $wostatuslist . '
                                    </div>
                                </div>
                            </td>',
                'Action' => '<td class="row">
                                <a class="deleteclicked btn btn-danger ' . $actionDisabledClass . '" style="' . $actionDisabledStyle . '" href="#" ' . ($readOnly ? '' : 'onclick="conformdelete(' . $id . ')"') . '><i class="fas fa-trash-alt"></i></a>
                                <form id="formdelete' . $id . '" action="' . route('checkbook.destroy', $id) . '" method="POST"
                                    class="mr-2">
                                    <input type="hidden" name="_token" value="' . csrf_token() . '"><input type="hidden" name="_method" value="DELETE">
                                </form>
                                <a class="btn btn-warning mr-1 ' . $actionDisabledClass . '" style="display: initial !important; ' . $actionDisabledStyle . '" href="' . route('checkbook.edit', $id) . '">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>',
                'WSStatus' => '<td>
                            <div id="wsstatusdropdown" class="dropdown">
                                <a href="" style="background-color: #fff;
                                border: 1px solid #ccc;
                                color: #333; padding: 0.575rem 0.75rem;
                                line-height: 1.5;" class="valuewsstatusdropdown' . $id . ' btn btn-white btn-sm btn-rounded ' . $dropdownClass . '" data-idstatus="' . $record->idstatusws . '" ' . $dropdownAttr . '>' . $record->wsstatus . '</a>
                                <div class="dropdown-menu">' . $wsstatuslist . '
                                </div>
                            </div>
                        </td>',
                'Export' => '<td>
                                <div class="btn-group">
                                    <a target="_blank" href="' . route('pdf.receipt', $id) . '" class=" btn btn-info fas fa-file-pdf">
                                         &nbspReceipt
                                    </a>
                                </div>
                            </td>',
            ];
        }

        return response()->json([
            'start' => $start,
            'draw' => $draw,
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordswithFilter,
            'aaData' => $data_arr,
        ]);
    }

    /**
     * Build the base CheckBook query with grouped global search and column filters.
     */
    private function buildCheckbookListQuery(Request $request, string $searchValue)
    {
        $query = CheckBook::query()
            ->leftJoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
            ->leftJoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
            ->leftJoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
            ->leftJoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
            ->leftJoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
            ->leftJoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
            ->leftJoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
            ->leftJoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
            ->leftJoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id');

        if ($searchValue !== '') {
            $like = '%' . mb_strtolower($searchValue, 'UTF-8') . '%';
            $searchableColumns = [
                'CAST(check_books.checkbook_id AS CHAR)',
                'check_books.check_in_date',
                'allproduct.MITRA',
                'allproduct.`Serial Number`',
                'offcb.staff_name',
                'ws.status',
                'check_books.battery_sn',
                'check_books.adaptors',
                'check_books.others',
                'offsales.staff_name',
                'check_books.pic_name',
                'check_books.pic_no',
                'check_books.problem_desc',
                'check_books.action_plan',
                'check_books.arccountsplicer',
                'repair_categories.category',
                'check_books.target_date_completion',
                'check_books.date_departure',
                'check_books.date_arrival',
                'check_books.proggress_remark',
                'check_books.actual_date_completion',
                'check_books.check_out_date',
                'check_books.work_order_approved_date',
                'repair_statuses.status',
                'payment_statuses.status',
                'work_order_statuses.status',
            ];

            $query->where(function ($q) use ($searchableColumns, $like) {
                foreach ($searchableColumns as $idx => $col) {
                    $method = $idx === 0 ? 'whereRaw' : 'orWhereRaw';
                    $q->{$method}("LOWER(COALESCE({$col}, '')) LIKE ?", [$like]);
                }
            });
        }

        // Column A: Repair Status multi-select
        $repairStatusIds = array_values(array_filter(
            array_map('intval', (array) $request->input('repair_status_ids', [])),
            function ($v) {
                return $v > 0;
            }
        ));
        if (! empty($repairStatusIds)) {
            $query->whereIn('check_books.repair_status_id', $repairStatusIds);
        }

        // Column B: Check In Date range (supports 'dd-MMM-YYYY' and 'YYYY-MM-DD')
        $dateExpr = "COALESCE(STR_TO_DATE(check_books.check_in_date, '%d-%b-%Y'), STR_TO_DATE(check_books.check_in_date, '%Y-%m-%d'))";
        $checkInFrom = trim((string) $request->input('check_in_from', ''));
        $checkInTo = trim((string) $request->input('check_in_to', ''));
        if ($checkInFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkInFrom)) {
            $query->whereRaw("{$dateExpr} >= ?", [$checkInFrom]);
        }
        if ($checkInTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkInTo)) {
            $query->whereRaw("{$dateExpr} <= ?", [$checkInTo]);
        }

        // Column C: Arc Count Splicer numeric min/max range
        $arcMin = trim((string) $request->input('arc_min', ''));
        $arcMax = trim((string) $request->input('arc_max', ''));
        if ($arcMin !== '' && is_numeric($arcMin)) {
            $query->whereRaw("check_books.arccountsplicer REGEXP '^[0-9]+(\\.[0-9]+)?$' AND CAST(check_books.arccountsplicer AS DECIMAL(15,2)) >= ?", [(float) $arcMin]);
        }
        if ($arcMax !== '' && is_numeric($arcMax)) {
            $query->whereRaw("check_books.arccountsplicer REGEXP '^[0-9]+(\\.[0-9]+)?$' AND CAST(check_books.arccountsplicer AS DECIMAL(15,2)) <= ?", [(float) $arcMax]);
        }

        return $query;
    }

    /**
     * Apply whitelisted column sorting with deterministic CBID tie-breaker.
     */
    private function applyCheckbookSorting($query, string $columnKey, string $direction): void
    {
        $dateSortExpr = function ($col) {
            return "COALESCE(STR_TO_DATE({$col}, '%d-%b-%Y'), STR_TO_DATE({$col}, '%Y-%m-%d'))";
        };

        $sortableMap = [
            'id' => 'check_books.checkbook_id',
            'mitra' => 'allproduct.MITRA',
            'serialnumber' => 'allproduct.`Serial Number`',
            'pstaff_name' => 'offcb.staff_name',
            'wsstatus' => 'ws.status',
            'others' => 'check_books.others',
            'cbstaff_name' => 'offsales.staff_name',
            'pic_name' => 'check_books.pic_name',
            'pic_no' => 'check_books.pic_no',
            'problem_desc' => 'check_books.problem_desc',
            'action_plan' => 'check_books.action_plan',
            'category' => 'repair_categories.category',
            'proggress_remark' => 'check_books.proggress_remark',
            'crstatus' => 'repair_statuses.status',
            'payment_status' => 'payment_statuses.status',
            'wstatus' => 'work_order_statuses.status',
        ];

        $dateColumns = [
            'check_in_date' => 'check_books.check_in_date',
            'target_date_completion' => 'check_books.target_date_completion',
            'date_departure' => 'check_books.date_departure',
            'date_arrival' => 'check_books.date_arrival',
            'actual_date_completion' => 'check_books.actual_date_completion',
            'check_out_date' => 'check_books.check_out_date',
            'work_order_approved_date' => 'check_books.work_order_approved_date',
        ];

        if ($columnKey === 'arccountsplicer') {
            $query->orderByRaw("CASE WHEN check_books.arccountsplicer REGEXP '^[0-9]+(\\.[0-9]+)?$' THEN CAST(check_books.arccountsplicer AS DECIMAL(15,2)) ELSE NULL END {$direction}");
        } elseif (isset($dateColumns[$columnKey])) {
            $expr = $dateSortExpr($dateColumns[$columnKey]);
            $query->orderByRaw("{$expr} {$direction}");
        } elseif (isset($sortableMap[$columnKey])) {
            $query->orderBy($sortableMap[$columnKey], $direction);
        } else {
            $query->orderBy('check_books.checkbook_id', $direction);
        }

        // Deterministic tie-breaker
        if ($columnKey !== 'id') {
            $query->orderBy('check_books.checkbook_id', 'desc');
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
