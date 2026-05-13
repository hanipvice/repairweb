<?php

namespace App\Http\Controllers;

use App\Exports\RepairStatusExport;
use App\Models\RepairStatus;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RepairStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listRepairStat=RepairStatus::orderby('status')->get();

        return view('repairstat.index',[
            'listrepairstat'=>$listRepairStat
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('repairstat.createrepairstat');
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
            'repair_status_id'=>'required'
        ]);
        RepairStatus::create([
            'status' => $request->repair_status_id
        ]);

        return redirect()->route('repairstat');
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
        $repairstat=RepairStatus::find($id);

        return view('repairstat.editrepairstat',[
            'datarepairstat'=>$repairstat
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
        $repairstat=RepairStatus::find($id);
        $repairstat->status=$request->repair_status_id;
        $repairstat->save();

        return redirect()->route('repairstat');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $repairstat=RepairStatus::find($id);
        $repairstat->delete();

        return redirect()->route('repairstat');
    }

    public function export()
    {
        return Excel::download(new RepairStatusExport, 'Repair Status.xlsx');
    }
}
