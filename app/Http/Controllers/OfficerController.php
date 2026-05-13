<?php

namespace App\Http\Controllers;

use App\Exports\OfficerExport;
use App\Models\Officer;
use App\Models\Position;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class OfficerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listOfficer=Officer::with('position')->orderby('staff_name')->get();
        return view('officer.index',[
            'listofficer'=>$listOfficer
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $listPosition = Position::get();

        return view('officer.createofficer',[
            'listPosition' => $listPosition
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
            'staff_name'=>'required',
            'staff_email'=>'required|email',
            'position_id'=>'required'
        ]);
        Officer::create([
            'staff_name' => $request->staff_name,
            'staff_email'=> $request->staff_email,
            'position_id'=> $request->position_id
        ]);

        return redirect()->route('officer');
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
        $officer=Officer::find($id);
        $listPosition = Position::get();

        return view('officer.editofficer',[
            'dataofficer'=>$officer,
            'listPosition'=> $listPosition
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
        $officer=Officer::find($id);
        $officer->staff_name=$request->staff_name;
        $officer->staff_email=$request->staff_email;
        $officer->position_id=$request->position_id;
        $officer->save();

        return redirect()->route('officer');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $officer=Officer::find($id);
        $officer->delete();

        return redirect()->route('officer');
    }

    public function export()
    {
        return Excel::download(new OfficerExport, 'Officer.xlsx');
    }
}
