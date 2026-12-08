<?php

namespace App\Http\Controllers;

use App\Exports\LoanbookExport;
use App\Models\LoanBook;
use App\Models\Type;
use App\Models\AllProduct;
use App\Models\LoanStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon ;
use Maatwebsite\Excel\Facades\Excel;
Use DB;

class LoanbookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Menampilkan table loanbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('loanbook.index');
    }

    /**
     * Menampilkan form menambah loanbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listType = Type::get();

        return view('loanbook.create',[
            'listType'=>$listType
        ]);
    }

    public function loadData(Request $request)
    {
    	if ($request->has('q')) {
            $data = AllProduct::select("id", DB::raw("concat(Brand, ' | ', MERK, ' | ', `NAMA ITEM`, ' | ', `Serial Number`) as serialnumber"))
            ->where("Serial Number","LIKE","%{$request->q}%")
            ->where(function ($query)  {
                $query
                ->where('MITRA', 'like', '%telemedia%')
                ->orwhere('MITRA', 'like', '%demo%')
                ->orwhere('MITRA', 'like', '%demo%')
                ->orwhere('MITRA', 'like', '%viavi%');
            })
            ->take(10)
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
     * Menangkap data form loanbook dan memasukkan kedalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //if ($request->ajax()) {
            $newloanbookid=LoanBook::latest('loanbook_id')->first();
            //dd(nl2br($request->kelengkapan));
            $newloanbook = LoanBook::create([
                'loanbook_id'=>$newloanbookid->loanbook_id + 1,
                'peminjam'=> $request->peminjam,
                'peminjam_date'=> $request->peminjam_date,
                'allproduct_id'=> $request->idAllProduct,
                'type_id'=> $request->type_id,
                'pengirim'=> $request->pengirim,
                'kelengkapan'=> nl2br($request->kelengkapan),
                'loan_status_id'=>1
            ]);
        //}
        return redirect()->route('loanbook');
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
     * Menampilkan form edit untuk satu data loanbook.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $loanbook=LoanBook::where('loanbook_id', '=', $id)->get()->first();
        
        $defaultSelectProduct = AllProduct::select("id", DB::raw("concat(Brand, ' | ', MERK, ' | ', `NAMA ITEM`, ' | ', `Serial Number`) as serialnumber"))
        ->where("id","=", $loanbook->allproduct_id)->first();

        $listLoanStatus = LoanStatus::get();
        $listType = Type::get();
        
        return view('loanbook.edit',[
            'dataloanbook'=>$loanbook,
            'listLoanStatus'=>$listLoanStatus,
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
        $loanbook=LoanBook::where('loanbook_id', '=', $id)->get()->first();        
        $loanbook->peminjam_date=$request->peminjam_date;
        $loanbook->peminjam=$request->peminjam;
        $loanbook->allproduct_id=$request->idAllProduct;
        $loanbook->type_id=$request->type_id;
        $loanbook->pengirim=$request->pengirim;
        $loanbook->kelengkapan=nl2br($request->kelengkapan);
        $loanbook->loan_status_id=$request->loan_status_id;
        $loanbook->kembali_date=$request->kembali_date;
        $loanbook->penerima=$request->penerima;
        $loanbook->save();

        $loanbook = LoanBook::all()->where('loanbook_id', '=', $id)->first();
        $loanbookupdate['updated_at'] = Carbon::now()->toDateTimeString();
        $loanbook->update($loanbookupdate);

        return redirect()->route('loanbook');
    }

    /**
     * Menghapus data sesuai dengan ID yang diberikan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $loanbook = LoanBook::where('loanbook_id', '=', $id)->delete();

        return redirect()->route('loanbook');
    }

    public function export()
    {
        return Excel::download(new LoanbookExport, 'Loanbook.xlsx');
    }

    public function loanbooklist(Request $request)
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

            $crstatus = LoanStatus::all();

            // Total records             
            $totalRecords = LoanBook::select('count(*) as allcount')->count(); 
            $totalRecordswithFilter =  LoanBook::select('count(*) as allcount')
                ->leftjoin('loan_statuses', 'loan_books.loan_status_id', '=', 'loan_statuses.id')
                ->leftjoin('allproduct', 'loan_books.allproduct_id', '=', 'allproduct.id')
                ->where('loan_books.loanbook_id', 'like', '%'.$searchValue .'%')
                ->count();

            $records  =  LoanBook::orderBy($columnName,$columnSortOrder)
                ->leftjoin('loan_statuses', 'loan_books.loan_status_id', '=', 'loan_statuses.id')
                ->leftjoin('allproduct', 'loan_books.allproduct_id', '=', 'allproduct.id')
                ->where('loan_books.loanbook_id', 'like', '%'.$searchValue .'%')
                ->select( 'loan_books.loanbook_id as id', 'loan_books.kelengkapan', 'loan_books.peminjam', 'loan_books.allproduct_id', 'loan_books.type_id', 
                    'loan_books.peminjam_date', 'loan_books.pengirim', 'loan_books.kembali_date', 'loan_books.penerima',
                    'loan_statuses.id as idloan', 'loan_statuses.status as crstatus', 'loan_statuses.background_color as backcolor', 'loan_statuses.color as color', 
                    'allproduct.MERK', 'allproduct.Brand', 'allproduct.MITRA as mitra', 'allproduct.Serial Number as serialnumber')   
                ->skip($start) 
                ->take($rowperpage)  
                ->get();

            $data_arr = array(); 
            $sno = $start+1; 
            
            $readOnly = \Illuminate\Support\Facades\Auth::check() && ! \Illuminate\Support\Facades\Auth::user()->canModifyData();
            $dropdownClass = $readOnly ? '' : 'dropdown-toggle';
            $dropdownAttr = $readOnly ? 'style="pointer-events: none;"' : 'data-toggle="dropdown" aria-expanded="false"';
            $actionDisabledClass = $readOnly ? 'disabled' : '';
            $actionDisabledStyle = $readOnly ? 'pointer-events: none; opacity: 0.6;' : '';

            foreach($records as $record){
                $id = $record->id;
                $allproduct_id = $record->allproduct_id;
                $type_id = $record->type_id;
                $MERK = $record->MERK;
                $Brand = $record->Brand;
                $serialnumber = $record->serialnumber;
                $kelengkapan = $record->kelengkapan;
                $peminjam = $record->peminjam;
                $peminjam_date = $record->peminjam_date;
                $pengirim = $record->pengirim;
                $kembali_date = $record->kembali_date;
                $penerima = $record->penerima;
                
                $loanstatuslist = "";
                foreach ($crstatus as $status)
                {
                    $loanstatuslist = $loanstatuslist.'<a style="background-color:'.$status->background_color.'; color: '.$status->color.';" class="loanstatusclicked dropdown-item" data-backcolor="'.$status->background_color.'" data-color="'.$status->color.'" data-idloanbook="'.$id.'" data-idstatus="'.$status->id .'" href="#">'. $status->status .'</a>';
                }
              
                $data_arr[] = array(                     
                    "id" => $id,
                    "allproduct_id" => $allproduct_id,
                    "type_id" => $type_id,
                    "MERK" => $MERK,
                    "Brand" => $Brand,
                    "serialnumber" => $serialnumber,
                    "kelengkapan" => $kelengkapan,
                    "peminjam" => $peminjam,
                    "peminjam_date" => $peminjam_date,
                    "pengirim" => $pengirim,
                    "kembali_date" => $kembali_date,
                    "penerima" => $penerima,                    
                    "Loanstatus" => '<td class="yahoo">
                                    <div id="loanstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:'.$record->backcolor.';
                                        border: 1px solid #ccc;
                                        color: '.$record->color.'; padding: 0.575rem 0.75rem;
                                        line-height: 1.5; '.($readOnly ? 'pointer-events: none;' : '').'" class="valueloanstatusdropdown'.$id.' btn btn-white btn-sm btn-rounded '.$dropdownClass.'" data-idstatus="'.$record->idloan.'" '.$dropdownAttr.'>'.$record->crstatus.'</a>
                                        <div class="dropdown-menu">'.$loanstatuslist.'
                                        </div>
                                    </div>
                                </td>',
                    "Action" => '<td class="row">'.
                                '<a class="deleteclicked btn btn-danger '.$actionDisabledClass.'" style="'.$actionDisabledStyle.'" href="#" '.($readOnly ? '' : 'onclick="conformdelete('.$id.')"').'><i class="fas fa-trash-alt"></i></a>'.
                                '<form id="formdelete'.$id.'" action="'.route('loanbook.destroy', $id).'" method="POST"
                                    class="mr-2">
                                    <input type="hidden" name="_token" value="'.csrf_token().
                                    '"><input type="hidden" name="_method" value="DELETE">'.   
                                '</form>                    
                                <a class="btn btn-warning mr-1 '.$actionDisabledClass.'" style="display: initial !important; '.$actionDisabledStyle.'" href="'.route('loanbook.edit', $id).'">
                                    <i class="fas fa-edit"></i>
                                </a>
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

    public function updateloanbookstatus(Request $request)
    {        
        //dd($request);
        $loanbook = LoanBook::all()->where('loanbook_id', '=', $request->idloanbook)->first();
        $loanbookupdate['loan_status_id'] = $request->idstatus;
        $loanbookupdate['updated_at'] = Carbon::now()->toDateTimeString();

        $loanbook->update($loanbookupdate);
        return $loanbook->loanbook_id;
    } 
}
