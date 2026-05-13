<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;
use App\Exports\ProductExport;
use Maatwebsite\Excel\Facades\Excel;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $listPart=Part::orderby('part_name')->get();

        return view('part.index',[
            'listpart'=>$listPart
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
            return view('part.createpart');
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
            'part_name'=>'required',
            'part_price' => 'required'
        ]);
        Part::create([
            'part_name' => $request->part_name,
            'part_price' => $request->part_price
        ]);

        return redirect()->route('part');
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
        $part=Part::find($id);

        return view('part.editpart',[
            'datapart'=>$part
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
        $part=Part::find($id);
        $part->part_name=$request->part_id;
        $part->part_price=$request->part_id;
        $part->save();

        return redirect()->route('part');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $part=Part::find($id);
        $part->delete();

        return redirect()->route('part');
    }

    public function partexport()
    {
        return Excel::download(new ProductExport,'part.xlsx');
    }
}
