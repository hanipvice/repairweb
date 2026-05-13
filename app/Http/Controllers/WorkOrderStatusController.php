<?php

namespace App\Http\Controllers;

use App\Exports\WOStatusExport;
use App\Models\WorkOrderStatus;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WorkOrderStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listWOStat=WorkOrderStatus::orderby('status')->get();

        return view('wostat.index',[
            'listwostat'=>$listWOStat
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('wostat.createwostat');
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
            'wo_status_id'=>'required'
        ]);
        WorkOrderStatus::create([
            'status' => $request->wo_status_id
        ]);
        return redirect()->route('wostat');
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
        $wostat=WorkOrderStatus::find($id);

        return view('wostat.editwostat',[
            'datawostat'=>$wostat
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
        $wostat=WorkOrderStatus::find($id);
        $wostat->status=$request->wo_status_id;
        $wostat->save();

        return redirect()->route('wostat');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $wostat=WorkOrderStatus::find($id);
        $wostat->delete();

        return redirect()->route('wostat');
    }

    public function export()
    {
        return Excel::download(new WOStatusExport, 'Work Order Status.xlsx');
    }
}
