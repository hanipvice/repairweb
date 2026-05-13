<?php

namespace App\Http\Controllers;

use App\Exports\SendunNamaItemExport;
use App\Models\SendunNamaItem;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SendunNamaItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $listSendunNamaItem=SendunNamaItem::get();
        // $listSendunNamaItem=SendunNamaItem::where('nama_item','=','Viavi')->get();
        $listSendunNamaItem=SendunNamaItem::orderby('nama_item')->get();

        return view('sendunnamaitem.index',[
            'listsendunnamaitem'=>$listSendunNamaItem
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('sendunnamaitem.createsendunnamaitem');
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
            'sendunnamaitem_id'=>'required'
        ]);
        SendunNamaItem::create([
            'nama_item' => $request->sendunnamaitem_id
        ]);

        return redirect()->route('sendunnamaitem');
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
        $sendunnamaitem=SendunNamaItem::find($id);

        return view('sendunnamaitem.editsendunnamaitem',[
            'datasendunnamaitem'=>$sendunnamaitem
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
        $sendunnamaitem=SendunNamaItem::find($id);
        $sendunnamaitem->nama_item=$request->sendunnamaitem_id;
        $sendunnamaitem->save();

        return redirect()->route('sendunnamaitem');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sendunnamaitem=SendunNamaItem::find($id);
        $sendunnamaitem->delete();

        return redirect()->route('sendunnamaitem');
    }

    public function export()
    {
        return Excel::download(new SendunNamaItemExport, 'SendunNamaItem.xlsx');
    }
}
