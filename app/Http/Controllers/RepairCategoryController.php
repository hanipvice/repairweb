<?php

namespace App\Http\Controllers;

use App\Exports\RepairCategoryExport;
use App\Models\RepairCategory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RepairCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listRepairCat=RepairCategory::orderby('category')->get();

        return view('repaircat.index',[
            'listrepaircat'=>$listRepairCat
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('repaircat.createrepaircat');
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
            'repair_category_id'=>'required'
        ]);
        RepairCategory::create([
            'category' => $request->repair_category_id
        ]);

        return redirect()->route('repaircat');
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
        $repaircat=RepairCategory::find($id);

        return view('repaircat.editrepaircat',[
            'datarepaircat'=>$repaircat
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
        $repaircat=RepairCategory::find($id);
        $repaircat->category=$request->repair_category_id;
        $repaircat->save();

        return redirect()->route('repaircat');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $repaircat=RepairCategory::find($id);
        $repaircat->delete();

        return redirect()->route('repaircat');
    }

    public function export()
    {
        return Excel::download(new RepairCategoryExport, 'Repair Category.xlsx');
    }
}
