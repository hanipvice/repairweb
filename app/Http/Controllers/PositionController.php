<?php

namespace App\Http\Controllers;

use App\Exports\PositionExport;
use App\Models\Position;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listPosition=Position::orderby('nama_jabatan')->get();

        return view('position.index',[
            'listposition'=>$listPosition
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('position.createposition');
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
            'position_id'=>'required'
        ]);
        Position::create([
            'nama_jabatan' => $request->position_id
        ]);

        return redirect()->route('position');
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
        $position=Position::find($id);

        return view('position.editposition',[
            'dataposition'=>$position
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
        $position=Position::find($id);
        $position->nama_jabatan=$request->position_id;
        $position->save();

        return redirect()->route('position');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $position=Position::find($id);
        $position->delete();

        return redirect()->route('position');
    }

    public function export()
    {
        return Excel::download(new PositionExport, 'Position.xlsx');
    }
}
