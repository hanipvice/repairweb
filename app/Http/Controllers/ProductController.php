<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Exports\ProductExport;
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

class ProductController extends Controller
{
    /**
     * Menampilkan table checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $product = product::with('warrantystatus')->get();
        return view('product.index',compact('product'));

    }

    /**
     * Menampilkan form menambah checkbook.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $positionReciever=Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listReciever = Officer::with('position')->where('position_id','=',$positionReciever->id)->get();

        $listBrand = Brand::get();
        $listType = Type::get();
        $listWarrantystat = WarrantyStatus::get();

        return view('product.create',[
            'listReciever'=>$listReciever,
            'listBrand'=>$listBrand,
            'listType'=>$listType,
            'listWarrantystat'=>$listWarrantystat
        ]);
    }

    /**
     * Menangkap data form checkbook dan memasukkan kedalam database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_sn'=>'required|unique:product,unit_sn',
            'battery_sn'=>'required|unique:product,battery_sn',
            'adaptor'=>'required|unique:product,adaptors',
            'model'=>'required',
            'warranty_exp_date'=>'required',
            'check_in_date'=>'required',
            'officer_id'=>'required',
            'brand_id'=>'required',
            'type_id'=>'required',
            'status'=>'required',
            'warranty_status'=>'required'

        ]);

        Product::create([
            'unit_sn' => $request->unit_sn,
            'battery_sn' => $request->battery_sn,
            'adaptors' => $request->adaptor,
            'model' => $request->model,
            'warranty_exp_date' => $request->warranty_exp_date,
            'others' => $request->others,
            'check_in_date' => $request->check_in_date,
            'officer_id' => $request->officer_id,
            'brand_id' => $request->brand_id,
            'type_id' => $request->type_id,
            'status' => $request->status,
            'warranty_status' => $request->warranty_status,
        ]);
        return redirect()->route('product');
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
        $product=Product::find($id);
        $positionReciever=Position::where('nama_jabatan','=','Reciever, Preparer')->first();
        $listReciever = Officer::with('position')->where('position_id','=',$positionReciever->id)->get();
        $listBrand = Brand::get();
        $listType = Type::get();
        $listWarrantystat = WarrantyStatus::get();

        return view('product.edit',[
            'listReciever'=>$listReciever,
            'listBrand'=>$listBrand,
            'listType'=>$listType,
            'listWarrantystat'=>$listWarrantystat,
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
        $product=Product::find($id);
        $product->unit_sn=$request->unit_sn;
        $product->battery_sn=$request->battery_sn;
        $product->adaptors=$request->adaptor;
        $product->model=$request->model;
        $product->warranty_exp_date=$request->warranty_exp_date;
        $product->others=$request->others;
        $product->check_in_date=$request->check_in_date;
        $product->officer_id=$request->officer_id;
        $product->brand_id=$request->brand_id;
        $product->type_id=$request->type_id;
        $product->status=$request->status;
        $product->warranty_status=$request->warranty_status;
        $product->save();

        return redirect()->route('product');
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

    public function productexport()
    {
        return Excel::download(new ProductExport,'product.xlsx');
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

    public function productlist(Request $request)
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
            $totalRecords = Product::select('count(*) as allcount')->count(); 
            $totalRecordswithFilter =  Product::select('count(*) as allcount')
                ->leftjoin('customer_names', 'product.customer_id', '=', 'customer_names.id')
                ->leftjoin('models', 'product.model_id', '=', 'models.id')
                ->leftjoin('brands', 'product.brand_id', '=', 'brands.id')
                ->leftjoin('types', 'product.type_id', '=', 'types.id')
                ->leftjoin('warranty_statuses', 'product.warranty_status_id', '=', 'warranty_statuses.id')                
                ->where('product.id', 'like', '%'.$searchValue .'%')
                ->orwhere('customer_names.customer_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('brands.brand_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('types.type_unit', 'like', '%'.$searchValue .'%') 
                ->orwhere('models.model_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.unit_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.warranty_exp_date', 'like', '%'.$searchValue .'%') 
                ->orwhere('warranty_statuses.status', 'like', '%'.$searchValue .'%')
                ->count();
                
            $records  =  Product::orderBy($columnName,$columnSortOrder)
                ->leftjoin('customer_names', 'product.customer_id', '=', 'customer_names.id')
                ->leftjoin('models', 'product.model_id', '=', 'models.id')
                ->leftjoin('brands', 'product.brand_id', '=', 'brands.id')
                ->leftjoin('types', 'product.type_id', '=', 'types.id')
                ->leftjoin('warranty_statuses', 'product.warranty_status_id', '=', 'warranty_statuses.id')                
                ->where('product.id', 'like', '%'.$searchValue .'%')
                ->orwhere('customer_names.customer_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('brands.brand_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('types.type_unit', 'like', '%'.$searchValue .'%') 
                ->orwhere('models.model_name', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.unit_sn', 'like', '%'.$searchValue .'%') 
                ->orwhere('product.warranty_exp_date', 'like', '%'.$searchValue .'%') 
                ->orwhere('warranty_statuses.status', 'like', '%'.$searchValue .'%')
                ->select( 'product.id', 'customer_names.customer_name', 'brands.brand_name', 
                    'types.type_unit', 'models.model_name', 'product.unit_sn', 'product.warranty_exp_date', 'warranty_statuses.status as pwstatus')   
                ->skip($start) 
                ->take($rowperpage)  
                ->get();
        
            $data_arr = array(); 
            $sno = $start+1; 
            $readOnly = \Illuminate\Support\Facades\Auth::check() && ! \Illuminate\Support\Facades\Auth::user()->canModifyData();
            $actionDisabledClass = $readOnly ? 'disabled' : '';
            $actionDisabledStyle = $readOnly ? 'pointer-events: none; opacity: 0.6;' : '';

            foreach($records as $record){
                $id = $record->id;
                $customer_name = $record->customer_name;
                $brand_name = $record->brand_name;
                $type_unit = $record->type_unit;
                $model_name = $record->model_name;
                $unit_sn = $record->unit_sn;
                $warranty_exp_date = $record->warranty_exp_date;
                $pwstatus = $record->pwstatus;
                
                $data_arr[] = array( 
                    
                    "id" => $id,
                    "customer_name" => $customer_name,
                    "brand_name" => $brand_name,
                    "type_unit" => $type_unit,
                    "model_name" => $model_name,
                    "unit_sn" => $unit_sn,
                    "warranty_exp_date" => $warranty_exp_date,
                    "pwstatus" => $pwstatus,
                    "Action" => '<td class="row">
                                    <a class="btn btn-warning '.$actionDisabledClass.'" style="'.$actionDisabledStyle.'" href="'.route('product.edit', $id).'">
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
