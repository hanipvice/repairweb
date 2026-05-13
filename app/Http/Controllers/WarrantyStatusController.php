<?php

namespace App\Http\Controllers;

use App\Exports\WarrantyStatusExport;
use App\Models\WarrantyStatus;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WarrantyStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listWarrantyStat=WarrantyStatus::orderby('status')->get();

        return view('warrantystat.index',[
            'listwarrantystat'=>$listWarrantyStat
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('warrantystat.createwarrantystat');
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
            'warranty_status_id'=>'required'
        ]);
        WarrantyStatus::create([
            'status' => $request->warranty_status_id
        ]);

        return redirect()->route('warrantystat');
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
        $warrantystat=WarrantyStatus::find($id);

        return view('warrantystat.editwarrantystat',[
            'datawarrantystat'=>$warrantystat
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
        $warrantystat=WarrantyStatus::find($id);
        $warrantystat->status=$request->warranty_status_id;
        $warrantystat->save();

        return redirect()->route('warrantystat');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $warrantystat=WarrantyStatus::find($id);
        $warrantystat->delete();

        return redirect()->route('warrantystat');
    }

    public function export()
    {
        return Excel::download(new WarrantyStatusExport, 'Warranty Status.xlsx');
    }
}
