<?php

namespace App\Http\Controllers;

use App\Exports\TumtecNamaItemExport;
use App\Models\TumtecNamaItem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TumtecNamaItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $listTumtecNamaItem=TumtecNamaItem::get();
        // $listTumtecNamaItem=TumtecNamaItem::where('nama_item','=','Viavi')->get();
        $listTumtecNamaItem=TumtecNamaItem::orderby('nama_item')->get();

        return view('tumtecnamaitem.index',[
            'listtumtecnamaitem'=>$listTumtecNamaItem
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tumtecnamaitem.createtumtecnamaitem');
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
            'tumtecnamaitem_id'=>'required'
        ]);
        TumtecNamaItem::create([
            'nama_item' => $request->tumtecnamaitem_id
        ]);

        return redirect()->route('tumtecnamaitem');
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
        $tumtecnamaitem=TumtecNamaItem::find($id);

        return view('tumtecnamaitem.edittumtecnamaitem',[
            'datatumtecnamaitem'=>$tumtecnamaitem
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
        $tumtecnamaitem=TumtecNamaItem::find($id);
        $tumtecnamaitem->nama_item=$request->tumtecnamaitem_id;
        $tumtecnamaitem->save();

        return redirect()->route('tumtecnamaitem');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tumtecnamaitem=TumtecNamaItem::find($id);
        $tumtecnamaitem->delete();

        return redirect()->route('tumtecnamaitem');
    }

    public function export()
    {
        return Excel::download(new TumtecNamaItemExport, 'TumtecNamaItem.xlsx');
    }
}
