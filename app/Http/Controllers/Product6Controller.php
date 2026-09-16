<?php

namespace App\Http\Controllers;

use App\Models\Product6;
use App\Models\AllProduct;
use App\Exports\Product6Export;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Officer;
use App\Models\Position;
use App\Models\Brand;
use App\Models\Type;
use App\Models\WarrantyStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Product6Controller extends Controller
{
    /**
     * Menampilkan table checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        //$product6 = product6::with('warrantystatus')->get();
        return view('product6.index');

    }

    /**
     * Menampilkan form menambah checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('product6.create');
    }

    /**
     * Menangkap data form checkbook dan memasukkan kedalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $product=Product6::create([
            'Incoming Date' => $request->incoming_date,
            'MERK' => $request->merk,
            'NAMA ITEM' => $request->nama_item,
            'Serial Number' => $request->serial_number,
            'AC Adapter' => $request->ac_adapter,
            'Battery BU-11' => $request->battery,
            'Fiber Cleaver FC-6S' => $request->fiber_cleaver_fc,
            'QR Code' => $request->qr_code,
            'PID' => $request->pid,
            'Delivery Date' => $request->delivery_date,
            'Warranty Date' => $request->warranty_date,
            'MITRA' => $request->mitra,
        ]);
                                             
        AllProduct::create([
            'idbrand' => '6',
            'Brand' => 'Z1C',
            'idproduct' => $product->id,
            'MERK' => $request->merk,
            'NAMA ITEM' => $request->nama_item,
            'Serial Number' => $request->serial_number,
            'Warranty Date' => $request->warranty_date,
            'MITRA' => $request->mitra,
        ]);

        return redirect()->route('product6');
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
        $product=Product6::find($id);
        return view('product6.edit',[
            'dataproduct'=>$product,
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
        $product=Product6::find($id);
        $product->{"Incoming Date"}=$request->incoming_date;
        $product->MERK=$request->merk;
        $product->{"NAMA ITEM"}=$request->nama_item;
        $product->{"Serial Number"}=$request->serial_number;
        $product->{"AC Adapter"}=$request->ac_adapter;
        $product->{"Battery BU-11"}=$request->battery;
        $product->{"Fiber Cleaver FC-6S"}=$request->fiber_cleaver_fc;
        $product->{"QR Code"}=$request->qr_code;
        $product->PID=$request->pid;
        $product->{"Delivery Date"}=$request->delivery_date;
        $product->{"Warranty Date"}=$request->warranty_date;
        $product->MITRA=$request->mitra;
        $product->save();

        $allproduct=AllProduct::where('idbrand', '=', 6)->where('idproduct', '=', $id)->first();
        $allproduct->MERK=$request->merk;
        $allproduct->{"NAMA ITEM"}=$request->nama_item;
        $allproduct->{"Serial Number"}=$request->serial_number;
        $allproduct->{"Warranty Date"}=$request->warranty_date;
        $allproduct->MITRA=$request->mitra;
        $allproduct->save();

        return redirect()->route('product6');
    }

    /**
     * Menghapus data sesuai dengan ID yang diberikan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product6::where('id', '=', $id)->delete();
        $productall = AllProduct::where('idbrand', '=', 6)->where('idproduct', '=', $id)->delete();

        return redirect()->route('product6');
    }

    public function productexport()
    {
        return Excel::download(new Product6Export,'product6.xlsx');
    }

    public function productimport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
        ]);

        // Disimpan dengan nama acak di storage/app yang berada di luar document
        // root. Sebelumnya file dipindahkan ke public/ memakai nama asli dari
        // klien, sehingga berkas .php bisa diunggah lalu dieksekusi server.
        $path = $request->file('file')->store('imports');

        try {
            Excel::import(new ProductImport, Storage::path($path));
        } finally {
            Storage::delete($path);
        }

        return redirect('/product');
    }

    public function product6list(Request $request)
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
            $totalRecords = Product6::select('count(*) as allcount')->count(); 
            $totalRecordswithFilter =  Product6::select('count(*) as allcount')
                ->where('id', 'like', '%'.$searchValue .'%')
                ->orwhere('Incoming Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('MERK', 'like', '%'.$searchValue .'%') 
                ->orwhere('NAMA ITEM', 'like', '%'.$searchValue .'%') 
                ->orwhere('Serial Number', 'like', '%'.$searchValue .'%') 
                ->orwhere('AC Adapter', 'like', '%'.$searchValue .'%') 
                ->orwhere('Battery BU-11', 'like', '%'.$searchValue .'%') 
                ->orwhere('Fiber Cleaver FC-6S', 'like', '%'.$searchValue .'%') 
                ->orwhere('QR Code', 'like', '%'.$searchValue .'%')
                ->orwhere('PID', 'like', '%'.$searchValue .'%') 
                ->orwhere('Delivery Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('Warranty Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('MITRA', 'like', '%'.$searchValue .'%')
                ->count();
                             
            $records  =  Product6::orderBy($columnName,$columnSortOrder)
                ->where('id', 'like', '%'.$searchValue .'%')
                ->orwhere('Incoming Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('MERK', 'like', '%'.$searchValue .'%') 
                ->orwhere('NAMA ITEM', 'like', '%'.$searchValue .'%') 
                ->orwhere('Serial Number', 'like', '%'.$searchValue .'%') 
                ->orwhere('AC Adapter', 'like', '%'.$searchValue .'%') 
                ->orwhere('Battery BU-11', 'like', '%'.$searchValue .'%') 
                ->orwhere('Fiber Cleaver FC-6S', 'like', '%'.$searchValue .'%') 
                ->orwhere('QR Code', 'like', '%'.$searchValue .'%')
                ->orwhere('PID', 'like', '%'.$searchValue .'%') 
                ->orwhere('Delivery Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('Warranty Date', 'like', '%'.$searchValue .'%') 
                ->orwhere('MITRA', 'like', '%'.$searchValue .'%')
                ->select( 'id', 'Incoming Date as data1' , 'MERK as data2', 'NAMA ITEM as data3', 
                    'Serial Number as data4', 'AC Adapter as data5', 'Battery BU-11 as data6', 
                    'Fiber Cleaver FC-6S as data7', 'QR Code as data8',
                    'PID as data9', 'Delivery Date as data10', 'Warranty Date as data11', 'MITRA as data12')   
                ->skip($start) 
                ->take($rowperpage)  
                ->get();
        
            $data_arr = array(); 
            $sno = $start+1; 

            foreach($records as $record){
                $id = $record->id;
                $data1 = $record->data1;
                $data2 = $record->data2;
                $data3 = $record->data3;
                $data4 = $record->data4;
                $data5 = $record->data5;
                $data6 = $record->data6;
                $data7 = $record->data7;
                $data8 = $record->data8;
                $data9 = $record->data9;
                $data10 = $record->data10;
                $data11 = $record->data11;
                $data12 = $record->data12;
                
                $data_arr[] = array( 
                    
                    "id" => $id,
                    "data1" => $data1,
                    "data2" => $data2,
                    "data3" => $data3,
                    "data4" => $data4,
                    "data5" => $data5,
                    "data6" => $data6,
                    "data7" => $data7,
                    "data8" => $data8,
                    "data9" => $data9,
                    "data10" => $data10,
                    "data11" => $data11,
                    "data12" => $data12,
                    "Action" => '<td class="row">'.
                                '<a class="deleteclicked btn btn-danger" href="#"  onclick="conformdelete('.$id.')"><i class="fas fa-trash-alt"></i></a>'.
                                '<form id="formdelete'.$id.'" action="'.route('product6.destroy', $id).'" method="POST"
                                    class="mr-2">
                                    <input type="hidden" name="_token" value="'.csrf_token().
                                    '"><input type="hidden" name="_method" value="DELETE">'.   
                                '</form>                    
                                <a class="btn btn-warning mr-1" style="display: initial !important;" href="'.route('product6.edit', $id).'">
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
}
