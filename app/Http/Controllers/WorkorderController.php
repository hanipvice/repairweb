<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use App\Models\Position;
use App\Exports\WorkOrderExport;
use App\Models\CheckBook;
use App\Models\DetailWorkOrder;
use App\Models\Part;
use App\Models\WorkOrder;
use App\Models\PaymentStatus;
use App\Models\WorkOrderStatus;
use App\Support\Sparepart\PartWorkOrder;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use Auth;

class WorkorderController extends Controller
{
   /**
     * Menampilkan table workorder.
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
        
        $email = Auth::user()->email;
        //$listWO=WorkOrder::orderby('wo_no')->get();

        return view('workorder.index',compact('email'));
    }

    public function loadData(Request $request)
    {
    	if ($request->has('q')) {
            //dd($request->q);
            
            $data = CheckBook::select("id", "customer_name")
            ->where("id","LIKE","%{$request->q}%")
            ->get();

            //dd($data);

    		//$cari = $request->q;
    		//$data = DB::table('tblcompany')->select('idCompany', 'Company')->where('Company', 'LIKE', '%$cari%')->get();
    		return response()->json($data);
    	}
    }

    /**
     * Menampilkan form menambah workorder.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $positionReciever= Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listReciever = Officer::with('position')->where('position_id','=',$positionReciever->id)->get();
        $listWostat = WorkOrderStatus::get();
        $listPart = Part::get();
        $listCheckbook = CheckBook::get();

        return view('workorder.create',[
            'listReciever'=>$listReciever,
            'listWostat'=>$listWostat,
            'listPart' =>$listPart,
            'listCheckbook' =>$listCheckbook
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'wo_no'=>'required|unique:work_orders,wo_no',
            'wo_date'=>'required',
            'company_address'=>'required',
            'service_price'=>'required',
            'shipment_address'=>'required',
            'shipment_price'=>'required',
            'insurance_price'=>'required',
            'packing_price'=>'required',
            'officer_id'=>'required',
            'shipment_type'=>'required',
            'work_order_status_id'=>'required',
            'approve_pic_name'=>'required',
            'approve_pic_email'=>'required|email',
            'approve_pic_mobile'=>'required',
            'invoice_status'=>'required',
            'invoice_number'=>'required',
            'checkbook_id'=>'required'
        ]);

        $workOrder = WorkOrder::create([
            'wo_no' => $request->wo_no,
            'wo_date'=> $request->wo_date,
            'company_address'=> $request->company_address,
            'service_price'=> $request->service_price,
            'total_parts_price'=> 0,
            'shipment_address'=> $request->shipment_address,
            'shipment_price'=> $request->shipment_price,
            'insurance_price'=> $request->insurance_price,
            'packing_price'=> $request->packing_price,
            'grand_total'=> 0,
            'officer_id'=> $request->officer_id,
            'shipment_type'=> $request->shipment_type,
            'work_order_status_id'=> $request->work_order_status_id,
            'approve_pic_name'=> $request->approve_pic_name,
            'approve_pic_email'=> $request->approve_pic_email,
            'approve_pic_mobile'=> $request->approve_pic_mobile,
            'invoice_status'=> $request->invoice_status,
            'invoice_number'=> $request->invoice_number,
            'checkbook_id'=> $request->checkbook_id
        ]);

        $jumlahHargaSemuaPart = 0;
        $ShipmentAndService = 0;

        foreach($request->detail_wo as $value){
            $part = Part::where('id', '=', $value)->first();

            DetailWorkOrder::create([
            'work_order_id' => $workOrder->id,
            'part_name' => $part->part_name,
            'part_price' => $part->part_price
            ]);
            $jumlahHargaSemuaPart = $jumlahHargaSemuaPart + $part->part_price;
        }

        $workOrder->total_parts_price = $jumlahHargaSemuaPart;
        $workOrder->grand_total = $request->shipment_price + $request->insurance_price + $request->packing_price + $jumlahHargaSemuaPart;
        $workOrder->save();

        return redirect()->route('workorder');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $wo=WorkOrder::where('checkbook_id', '=', $id)->get()->first();

        $wostatus = CheckBook::leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
        ->select('check_books.checkbook_id', 'check_books.work_order_status_id', 'work_order_statuses.status as wstatus')
        ->where("check_books.checkbook_id","=", $id)->first();

        $positionReciever= Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listReciever = Officer::with('position')->where('position_id','=',$positionReciever->id)->get();
        $listWOStatus = WorkOrderStatus::whereNotIn('work_order_statuses.id', [5,6])->get();
        $listPart = Part::get();
        $listPaymentStatus = PaymentStatus::get();

        // tampilkan susunan yang akan disimpan, supaya harga diketik untuk part yang benar
        $harga = [$wo->part_1_price, $wo->part_2_price, $wo->part_3_price, $wo->part_4_price];
        $partStok = $this->susunPartDariStok($id, [$wo->part_1_name, $wo->part_2_name, $wo->part_3_name, $wo->part_4_name], $harga);
        $perhatian = $this->perhatianPart($id, $partStok, $harga);

        return view('workorder.edit',[
            'partStok'=>$partStok,
            'perhatian'=>$perhatian,
            'kalimatPerhatian'=>PartWorkOrder::kalimatPerhatian($perhatian),
            'datawo'=> $wo,
            'wostatus'=>$wostatus,
            'listReciever'=>$listReciever,
            'listWOStatus'=>$listWOStatus,
            'listPart' =>$listPart,
            'listPaymentStatus'=>$listPaymentStatus,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $wo=WorkOrder::where('checkbook_id', '=', $id)->get()->first();
        $wo->wo_no=$request->wo_no;
        $wo->wo_date=$request->wo_date;
        $wo->invoice_number=$request->invoice_number;
        //$wo->payment_status_id=$request->payment_status_id;
        $wo->company_address=$request->company_address;
        $wo->service_price=str_replace('.', '', str_replace('Rp. ', '', $request->service_price));
        $wo->prepared_by_id=$request->prepared_by_id;                
        $wo->shipment_address_if_different=$request->shipment_address_if_different;
        $wo->approve_pic_name=$request->approve_pic_name;
        $wo->approve_pic_email=$request->approve_pic_email;
        $wo->approve_pic_mobile=$request->approve_pic_mobile;        
        $wo->domestic_shipment_price=str_replace('.', '', str_replace('Rp. ', '', $request->domestic_shipment_price));        
        $wo->domestic_shipment_description=$request->domestic_shipment_description;
        $wo->foreign_shipment_price=str_replace('.', '', str_replace('Rp. ', '', $request->foreign_shipment_price));
        $wo->foreign_shipment_description=$request->foreign_shipment_description;        
        $wo->total_service=str_replace('.', '', str_replace('Rp. ', '', $request->total_service));
        $wo->part_1_name=$request->part_1_name;
        $wo->part_1_price=str_replace('.', '', str_replace('Rp. ', '', $request->part_1_price));
        $wo->part_2_name=$request->part_2_name;
        $wo->part_2_price=str_replace('.', '', str_replace('Rp. ', '', $request->part_2_price));
        $wo->part_3_name=$request->part_3_name;
        $wo->part_3_price=str_replace('.', '', str_replace('Rp. ', '', $request->part_3_price));
        $wo->part_4_name=$request->part_4_name;
        $wo->part_4_price=str_replace('.', '', str_replace('Rp. ', '', $request->part_4_price));
        $wo->total_parts=str_replace('.', '', str_replace('Rp. ', '', $request->total_parts));
        $wo->grand_total=str_replace('.', '', str_replace('Rp. ', '', $request->grand_total));
        $wo->email_to=$request->email_to;

        // nama part yang diambil teknisi mengisi slot tanpa nama dan harga; harga tetap dari admin
        $harga = [$wo->part_1_price, $wo->part_2_price, $wo->part_3_price, $wo->part_4_price];
        $partStok = $this->susunPartDariStok(
            $id,
            [$wo->part_1_name, $wo->part_2_name, $wo->part_3_name, $wo->part_4_name],
            $harga
        );
        foreach (array_keys($partStok['dariStok']) as $i) {
            $kolom = 'part_' . ($i + 1) . '_name';
            $wo->$kolom = $partStok['nama'][$i];
        }

        $wo->save();

        $checkbook = CheckBook::all()->where('checkbook_id', '=', $id)->first();
        $checkbookupdate['work_order_status_id'] = $request->work_order_status_id;
        $checkbookupdate['payment_status_id'] = $request->payment_status_id;
        $checkbookupdate['updated_at'] = Carbon::now()->toDateTimeString();
        $checkbook->update($checkbookupdate);

        if ($partStok['sisa']) {
            $request->session()->flash('peringatan', 'CBID ' . $id . ': ada part yang diambil tetapi tidak muat di 4 baris part Work Order. Tidak masuk: ' . implode(', ', $partStok['sisa']) . '.');
        }

        // part bisa masuk slot di tengah siklus sunting; tanpa pesan ini penandanya
        // baru terlihat kalau formnya kebetulan dibuka ulang
        $kalimatPerhatian = PartWorkOrder::kalimatPerhatian($this->perhatianPart($id, $partStok, $harga));
        if ($kalimatPerhatian) {
            $request->session()->flash('perhatian', $kalimatPerhatian);
        }

        return redirect()->route('workorder');
    }

    /**
     * $cbid adalah check_books.checkbook_id (sama dengan work_orders.checkbook_id),
     * sedangkan catatan stok menyimpan check_books.id. Id baris itu ikut
     * dikembalikan lewat kunci 'checkBookId' supaya pemanggil tidak mencarinya lagi.
     */
    private function susunPartDariStok($cbid, array $slot, array $harga): array
    {
        $checkBookId = (int) CheckBook::where('checkbook_id', $cbid)->value('id');

        return PartWorkOrder::susun($slot, PartWorkOrder::namaDiambil($checkBookId), $harga)
            + ['checkBookId' => $checkBookId];
    }

    /**
     * Slot yang perlu dilihat admin, dihitung dari susunan yang sama dengan yang
     * disimpan.
     *
     * @param  array  $partStok  hasil susunPartDariStok()
     */
    private function perhatianPart($cbid, array $partStok, array $harga): array
    {
        return PartWorkOrder::perhatian(
            $partStok,
            $harga,
            PartWorkOrder::namaDibatalkan($partStok['checkBookId'], $cbid)
        );
    }

    public function export()
    {
        return Excel::download(new WorkOrderExport, 'Work Order.xlsx');
    }

    public function workorderlist(Request $request)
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


            //$listWO=WorkOrder::orderby('wo_no')->get();
            //dd($listWO);

            // Total records             
            $totalRecords = WorkOrder::select('count(*) as allcount')->count(); 
            $totalRecordswithFilter =  WorkOrder::select('count(*) as allcount')
                ->join('check_books', 'work_orders.checkbook_id', '=', 'check_books.checkbook_id')
                ->leftjoin('officers as offwo', 'work_orders.prepared_by_id', '=', 'offwo.id')

                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->where(function ($querydate) {
                    $querydate
                    ->where('check_books.check_out_date', '=', '')
                    ->orWhereNull('check_books.check_out_date');
                })
                ->whereNotIn('check_books.work_order_status_id', [5,6])
                ->where(function ($query)  use ($searchValue) {
                    $query
                    ->where('check_books.checkbook_id', 'like', '%'.$searchValue .'%')
                    ->orwhere('allproduct.MITRA', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.wo_no', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.wo_date', 'like', '%'.$searchValue .'%') 
                    ->orwhere('offwo.staff_name', 'like', '%'.$searchValue .'%')
                    
                    ->orwhere('work_orders.company_address', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.shipment_address_if_different', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_name', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_email', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_mobile', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.service_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.domestic_shipment_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.domestic_shipment_description', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.foreign_shipment_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.foreign_shipment_description', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.total_service', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.part_1_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_1_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_2_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_2_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_3_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_3_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_4_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_4_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.total_parts', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.grand_total', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.email_to', 'like', '%'.$searchValue .'%')
                    ->orwhere('payment_statuses.status', 'like', '%'.$searchValue .'%');
                    //->orwhere('work_orders.invoice_status', 'like', '%'.$searchValue .'%')  
                    //->orwhere('work_orders.invoice_number', 'like', '%'.$searchValue .'%');
                })               
                ->count();
                
            $records  =  WorkOrder::orderBy($columnName,$columnSortOrder)
                ->join('check_books', 'work_orders.checkbook_id', '=', 'check_books.checkbook_id')
                ->leftjoin('officers as offwo', 'work_orders.prepared_by_id', '=', 'offwo.id')

                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offcb', 'check_books.received_by_id', '=', 'offcb.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->where(function ($querydate) {
                    $querydate
                    ->where('check_books.check_out_date', '=', '')
                    ->orWhereNull('check_books.check_out_date');
                })
                ->whereNotIn('check_books.work_order_status_id', [5,6])                
                ->where(function ($query)  use ($searchValue) {
                    $query
                    ->where('check_books.checkbook_id', 'like', '%'.$searchValue .'%')
                    ->orwhere('allproduct.MITRA', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.wo_no', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.wo_date', 'like', '%'.$searchValue .'%') 
                    ->orwhere('offwo.staff_name', 'like', '%'.$searchValue .'%')
                    
                    ->orwhere('work_orders.company_address', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.shipment_address_if_different', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_name', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_email', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.approve_pic_mobile', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.service_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.domestic_shipment_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.domestic_shipment_description', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.foreign_shipment_price', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.foreign_shipment_description', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.total_service', 'like', '%'.$searchValue .'%') 
                    ->orwhere('work_orders.part_1_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_1_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_2_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_2_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_3_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_3_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_4_name', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.part_4_price', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.total_parts', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.grand_total', 'like', '%'.$searchValue .'%')
                    ->orwhere('work_orders.email_to', 'like', '%'.$searchValue .'%')
                    ->orwhere('payment_statuses.status', 'like', '%'.$searchValue .'%');
                    //->orwhere('work_orders.invoice_status', 'like', '%'.$searchValue .'%')  
                    //->orwhere('work_orders.invoice_number', 'like', '%'.$searchValue .'%');
                })   
                
                ->select('work_order_statuses.status as wstatus', 'offcb.staff_name as pstaff_name',
                    'offwo.staff_name as prepared_by', 'offsales.staff_name as cbstaff_name',
                    'check_books.*', 'repair_categories.category', 'repair_statuses.status as crstatus',
                    'payment_statuses.status as payment_status',
                    //'check_books.checkbook_id',
                    //'check_books.allproduct_id', 'check_books.type_id',
                    'allproduct.MITRA as mitra',
                    'work_orders.wo_no','work_orders.wo_date', 'work_orders.company_address', 
                    'work_orders.shipment_address_if_different', 'work_orders.approve_pic_name','work_orders.approve_pic_email', 
                    'work_orders.approve_pic_mobile', 'work_orders.service_price', 'work_orders.domestic_shipment_price', 
                    'work_orders.domestic_shipment_description','work_orders.foreign_shipment_price', 'work_orders.foreign_shipment_description', 
                    'work_orders.total_service', 'work_orders.part_1_name','work_orders.part_1_price', 'ws.status as pwstatus',
                    'work_orders.part_2_name','work_orders.part_2_price','work_orders.part_3_name','work_orders.part_3_price',
                    'work_orders.part_4_name','work_orders.part_4_price','work_orders.total_parts','work_orders.grand_total',
                    'work_orders.email_to','work_orders.invoice_status', 'work_orders.invoice_number', 'work_orders.sendemail')
                    
                    //'brands.brand_name', 'types.type_unit', 'models.model_name as model', 'product.unit_sn', 'product.warranty_exp_date', 'customer_names.customer_name')
                ->skip($start) 
                ->take($rowperpage)  
                ->get();
                //dd($records);
            $data_arr = array(); 
            $sno = $start+1; 

            $isViewer = \Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isViewer();
            $actionDisabledClass = $isViewer ? 'disabled' : '';
            $actionDisabledStyle = $isViewer ? 'pointer-events: none; opacity: 0.6;' : '';

            foreach($records as $record){
                $id = $record->checkbook_id;
                $mitra = $record->mitra;
                $wstatus = $record->wstatus;
                $wo_no = $record->wo_no;
                $wo_date = $record->wo_date;
                $prepared_by = $record->prepared_by;
                $company_address = $record->company_address; 
                $shipment_address_if_different = $record->shipment_address_if_different; 
                $approve_pic_name = $record->approve_pic_name; 
                $approve_pic_email = $record->approve_pic_email; 
                $approve_pic_mobile = $record->approve_pic_mobile; 
                $service_price = "Rp " . number_format((int)$record->service_price,0,',','.');
                $domestic_shipment_price = "Rp " . number_format((int)$record->domestic_shipment_price,0,',','.');
                $domestic_shipment_description = $record->domestic_shipment_description;
                $foreign_shipment_price = "Rp " . number_format((int)$record->foreign_shipment_price,0,',','.');
                $foreign_shipment_description = $record->foreign_shipment_description; 
                $total_service = "Rp " . number_format((int)$record->total_service,0,',','.');
                $part_1_name = $record->part_1_name;
                $part_1_price = "Rp " . number_format((int)$record->part_1_price,0,',','.');
                $part_2_name = $record->part_2_name;
                $part_2_price = "Rp " . number_format((int)$record->part_2_price,0,',','.');
                $part_3_name = $record->part_3_name;
                $part_3_price = "Rp " . number_format((int)$record->part_3_price,0,',','.');
                $part_4_name = $record->part_4_name;
                $part_4_price = "Rp " . number_format((int)$record->part_4_price,0,',','.');
                $total_parts = "Rp " . number_format((int)$record->total_parts,0,',','.');
                $grand_total = "Rp " . number_format((int)$record->grand_total,0,',','.');
                $email_to = $record->email_to;
                $invoice_status = $record->invoice_status;  
                $invoice_number = $record->invoice_number;
                $allproduct_id = $record->allproduct_id;
                $type_id = $record->type_id;

                $check_in_date = $record->check_in_date;
                $pstaff_name = $record->pstaff_name;
                $battery_sn = $record->battery_sn;
                $adaptors = $record->adaptors;
                $others = $record->others;
                $cbstaff_name = $record->cbstaff_name;
                $pic_name = $record->pic_name;
                $pic_no = $record->pic_no;
                $problem_desc = $record->problem_desc;
                $action_plan = $record->action_plan;
                $category = $record->category;
                $crstatus = $record->crstatus;
                $target_date_completion = $record->target_date_completion;
                $proggress_remark = $record->proggress_remark;
                $check_out_date = $record->check_out_date;
                $pwstatus = $record->pwstatus;
                $payment_status = $record->payment_status;
                $sendemail = $record->sendemail;

                //$brand_name = $record->brand_name;
                //$type_unit = $record->type_unit;
                //$model = $record->model;
                //$unit_sn = $record->unit_sn;
                //$warranty_exp_date = $record->warranty_exp_date;
                //$customer_name = $record->customer_name;
                
                $data_arr[] = array( 
                    "id" => $id,
                    "mitra" => $mitra,
                    "wstatus" => $wstatus,
                    "wo_no" => $wo_no,
                    "wo_date" => $wo_date,
                    "prepared_by" => $prepared_by,
                    "company_address" => $company_address, 
                    "shipment_address_if_different" => $shipment_address_if_different, 
                    "approve_pic_name" => $approve_pic_name, 
                    "approve_pic_email" => $approve_pic_email, 
                    "approve_pic_mobile" => $approve_pic_mobile, 
                    "service_price" => $service_price, 
                    "domestic_shipment_price" => $domestic_shipment_price, 
                    "domestic_shipment_description" => $domestic_shipment_description,
                    "foreign_shipment_price" => $foreign_shipment_price, 
                    "foreign_shipment_description" => $foreign_shipment_description, 
                    "total_service" => $total_service, 
                    "part_1_name" => $part_1_name,
                    "part_1_price" => $part_1_price,
                    "part_2_name" => $part_2_name,
                    "part_2_price" => $part_2_price,
                    "part_3_name" => $part_3_name,
                    "part_3_price" => $part_3_price,
                    "part_4_name" => $part_4_name,
                    "part_4_price" => $part_4_price,
                    "total_parts" => $total_parts,
                    "grand_total" => $grand_total,
                    "email_to" => $email_to,
                    "invoice_status" => $invoice_status,  
                    "invoice_number" => $invoice_number, 
                    "payment_status" => $payment_status,  
                    "allproduct_id" => $allproduct_id,
                    "type_id" => $type_id,
                    "pwstatus" => $pwstatus,

                    //"brand_name" => $brand_name,
                    //"type_unit" => $type_unit,
                    //"model" => $model,
                    //"unit_sn" => $unit_sn,
                    //"warranty_exp_date" => $warranty_exp_date,
                    //"customer_name" => $customer_name,

                    "check_in_date" => $check_in_date,
                    "pstaff_name" => $pstaff_name,
                    "battery_sn" => $battery_sn,
                    "adaptors" => $adaptors,
                    "others" => $others,
                    "cbstaff_name" => $cbstaff_name,
                    "pic_name" => $pic_name,
                    "pic_no" => $pic_no,
                    "problem_desc" => $problem_desc,
                    "action_plan" => $action_plan,
                    "category" => $category,
                    "crstatus" => $crstatus,
                    "target_date_completion" => $target_date_completion,
                    "proggress_remark" => $proggress_remark,
                    "check_out_date" => $check_out_date,                    
                    "sendemail" => $sendemail,
                                        
                    "Action" => '<td class="row"><a class="btn btn-warning '.$actionDisabledClass.'" style="display: initial !important; '.$actionDisabledStyle.'" href="'.route('workorder.edit',$id).'"><i class="fas fa-edit"></a><td>', 
                    "Export" => '<td>
                                    <div class="btn-group">
                                        <a target="_blank" href="'.route('pdf.workorder', $id).'" class=" btn btn-info fas fa-file-pdf '.$actionDisabledClass.'" style="'.$actionDisabledStyle.'">
                                             &nbsp Receipt  
                                        </a>
                                    </div>
                                </td>',
                    "SendEmail" => '<td>
                                    <div class="btn-group">
                                        <a id="sendemail'.$id.'" class="sendemailclicked btn btn-success fas fa-envelope '.$actionDisabledClass.'" style="'.$actionDisabledStyle.'" data-idcheckbook="'.$id.'" href="#">&nbsp Send ('.$sendemail.')</a>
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

    public function sendemail(Request $request)
    {        
        $emails = $request->emails;
        $id = $request->idcheckbook;
        $details = [
            'title' => 'Work Order Email',
            'body' => 'Berikut Workorder anda',
            'name' => 'muktikjkj'
        ];
   
        Mail::send(new \App\Mail\SendWoMail($details, $emails, $id));


        $workorder = WorkOrder::all()->where('checkbook_id', '=', $id)->first();
        $sendemail = (int)($workorder->sendemail) + 1;
        $workorderupdate['sendemail'] = $sendemail;
        $workorderupdate['updated_at'] = Carbon::now()->toDateTimeString();

        $workorder->update($workorderupdate);
       
        return $sendemail;
    } 

    public function woprint()
    {
        return view('workorder.woprint');
    }
}
