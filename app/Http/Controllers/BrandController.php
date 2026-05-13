<?php

namespace App\Http\Controllers;

use App\Exports\BrandExport;
use App\Models\Brand;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $listBrand=Brand::get();
        // $listBrand=Brand::where('brand_name','=','Viavi')->get();
        $listBrand=Brand::orderby('brand_name')->get();

        return view('brand.index',[
            'listbrand'=>$listBrand
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('brand.createbrand');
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
            'brand_id'=>'required'
        ]);
        Brand::create([
            'brand_name' => $request->brand_id
        ]);

        return redirect()->route('brand');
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
        $brand=Brand::find($id);

        return view('brand.editbrand',[
            'databrand'=>$brand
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
        $brand=Brand::find($id);
        $brand->brand_name=$request->brand_id;
        $brand->save();

        return redirect()->route('brand');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $brand=Brand::find($id);
        $brand->delete();

        return redirect()->route('brand');
    }

    public function export()
    {
        return Excel::download(new BrandExport, 'Brand.xlsx');
    }
}
