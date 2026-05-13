<?php

namespace App\Http\Controllers;

use App\Models\AllProduct;
use App\Exports\LoanDataExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class LoandataController extends Controller
{
    /**
     * Menampilkan table checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('loandata.index');
    }

    /**
     * Menampilkan form menambah checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('loandata.create');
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
    }

    public function exportloandata()
    {
        return Excel::download(new LoanDataExport,'loandata.xlsx');
    }

    public function loandatalist(Request $request)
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

            // Total records        
            $records1 = //"SELECT * FROM allproduct where mitra like '%telemedia%' or mitra like '%demo%' or mitra like '%pinjam%' or mitra like '%viavi%' order by `Serial Number` asc, MERK asc";
                        "SELECT a.*,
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
                    else '' end as `Incoming Date`
                    FROM allproduct as a
                    where a.mitra like '%telemedia%' or a.mitra like '%demo%' or a.mitra like '%pinjam%' or a.mitra like '%viavi%' order by a.`Serial Number` asc, a.MERK asc";
            $totalRecords = AllProduct::from( DB::raw("({$records1}) as sub") )->withTrashed()->count();
            
            $totalRecordswithFilter =  AllProduct::from( DB::raw("({$records1}) as sub") )->withTrashed()
                ->where(function ($query)  use ($searchValue) {
                    $query
                    ->where('id', 'like', '%'.$searchValue .'%')
                    ->orwhere('Incoming Date', 'like', '%'.$searchValue .'%')
                    ->orwhere('MITRA', 'like', '%'.$searchValue .'%')
                    //->orwhere('Brand', 'like', '%'.$searchValue .'%') 
                    ->orwhere('MERK', 'like', '%'.$searchValue .'%') 
                    ->orwhere('NAMA ITEM', 'like', '%'.$searchValue .'%') 
                    ->orwhere('Serial Number', 'like', '%'.$searchValue .'%') 
                    ->orwhere('Warranty Date', 'like', '%'.$searchValue .'%') 
                    ->orwhere('created_at', 'like', '%'.$searchValue .'%') 
                    ->orwhere('updated_at', 'like', '%'.$searchValue .'%'); 
                })
                ->count();
             
            $records = AllProduct::from( DB::raw("({$records1}) as sub") )->withTrashed()->orderBy($columnName,$columnSortOrder)
                ->Where(function ($query)  use ($searchValue) {
                    $query
                    ->where('id', 'like', '%'.$searchValue .'%')
                    ->orwhere('Incoming Date', 'like', '%'.$searchValue .'%')
                    ->orwhere('MITRA', 'like', '%'.$searchValue .'%')
                    //->orwhere('Brand', 'like', '%'.$searchValue .'%') 
                    ->orwhere('MERK', 'like', '%'.$searchValue .'%') 
                    ->orwhere('NAMA ITEM', 'like', '%'.$searchValue .'%') 
                    ->orwhere('Serial Number', 'like', '%'.$searchValue .'%') 
                    ->orwhere('Warranty Date', 'like', '%'.$searchValue .'%') 
                    ->orwhere('created_at', 'like', '%'.$searchValue .'%') 
                    ->orwhere('updated_at', 'like', '%'.$searchValue .'%'); 
                })
                ->select( 'id', 'Incoming Date as Incoming_Date', 'MITRA' , 'Brand', 'MERK', 
                    'NAMA ITEM as NAMA_ITEM', 'Serial Number as Serial_Number', 'Warranty Date as Warranty_Date')   
                ->skip($start) 
                ->take($rowperpage)  
                ->get();

            $data_arr = array(); 
            $sno = $start+1; 

            foreach($records as $record){
                $id = $record->id;
                $Incoming_Date = $record->Incoming_Date;
                $MITRA = $record->MITRA;
                //$Brand = $record->Brand;
                $MERK = $record->MERK;
                $NAMA_ITEM = $record->NAMA_ITEM;
                $Serial_Number = $record->Serial_Number;
                $Warranty_Date = $record->Warranty_Date;
                
                $data_arr[] = array( 
                    
                    "rowid" => '',
                    "id" => $id,
                    "Incoming_Date" => $Incoming_Date,
                    "MITRA" => $MITRA,
                    //"Brand" => $Brand,
                    "MERK" => $MERK,
                    "NAMA_ITEM" => $NAMA_ITEM,
                    "Serial_Number" => $Serial_Number,
                    "Warranty_Date" => $Warranty_Date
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
}
