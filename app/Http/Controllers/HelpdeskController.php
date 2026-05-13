<?php

namespace App\Http\Controllers;

use App\Models\AllProduct;
use App\Models\CheckBook;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon ;
use DB;

class HelpdeskController extends Controller
{
    /**,
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('helpdesk.index',[
            'tab'=>'warranty',
            'info'=>''
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    }

    public function caricompany(Request $request)
    {
    	if ($request->has('q')) {
            //$data = AllProduct::select("id", DB::raw("concat(Brand, ' | ', MERK, ' | ', `NAMA ITEM`, ' | ', `Serial Number`) as serialnumber"))
            //->where("Serial Number","LIKE","%{$request->q}%")->take(10)
            //->get();

            $data = DB::select('select (@row_number := @row_number + 1) AS id, mitra from
            (select distinct mitra from allproduct) as a, (SELECT @row_number := 0) AS x where mitra like \'%'.$request->q.'%\';');
            return response()->json($data);
    	}
    }

    public function warranty(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'captcha' => 'required|captcha'
         ]);
   
         if ($validator->fails()) {
            //return redirect()->Back()->withInput()->withErrors($validator);
            return redirect()->Back()->withInput()->withErrors(['g-recaptcha-warranty'=>'Invalid recaptcha', 
            'warranty' => 1, 'tab' => 'warranty']);
   
         }else{
            $data = AllProduct::select("id")
            ->where("MITRA","LIKE","%{$request->mitra}%")
            ->where("Serial Number","=", $request->serialnumber)->take(1)
            ->get();

            if ($data->count() > 0)
            {
                $productinfo = getProductInfoDetail($data[0]->id, '');
                return view('helpdesk.index',[
                    'tab'=>'warranty',
                    'info'=>json_encode(strip_tags(str_replace('<br>', 'br', $productinfo)))
                ]);
                }
            else
            {
                return view('helpdesk.index',[
                    'tab'=>'warranty',
                    'info'=>json_encode("Tool tidak ditemukan")
                ]);
    
            }
        }
    }

    public function service(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'captcha' => 'required|captcha'
         ]);
   
        if ($validator->fails()) {
            return redirect()->Back()->withInput()->withErrors(['g-recaptcha-service'=>'Invalid recaptcha', 
            'service' => 1, 'tab' => 'service']);
        }else{
            $data = AllProduct::select("id")
            ->where("MITRA","LIKE","%{$request->mitraservice}%")
            ->where("Serial Number","=", $request->serialnumberservice)->take(1)
            ->get();

            if ($data->count() > 0)
            {
                $totalRecords =  CheckBook::
                where('check_books.allproduct_id', '=', $data[0]->id)
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->count();
    
                if ($totalRecords > 0)
                {
                    return view('helpdesk.index',[
                        'tab'=>'service',
                        'info'=>'exist'
                    ]);
                }
                else
                {
                    $newcheckbookid=CheckBook::latest('checkbook_id')->first();
            
                    $newcheckbook = CheckBook::create([
                        'checkbook_id'=>$newcheckbookid->checkbook_id + 1,
                        'check_in_date'=> Carbon::now()->toDateTimeString(),
                        'pic_name'=> $request->picname,
                        'pic_no'=> $request->picmobile,
                        'problem_desc'=> $request->problem_desc,
                        'repair_status_id'=> 9,
                        'work_order_status_id' => 5,
                        'allproduct_id'=> $data[0]->id
                    ]);

                    return view('helpdesk.index',[
                                'tab'=>'service',
                                'info'=>'success'
                            ]);
                }
                    
            }
            else
            {
                return view('helpdesk.index',[
                    'tab'=>'service',
                    'info'=>'notfound'
                ]);
    
            }
        }
    }

    public function customerservice(Request $request)
    {
        if ($request->id == '1')
        {
            $validator = Validator::make($request->all(), [
                'captcha' => 'required|captcha'
            ]);
    
            if ($validator->fails()) {
                //return redirect()->Back()->withInput()->withErrors($validator);
                return redirect()->Back()->withInput()->withErrors(['g-recaptcha-warranty'=>'Invalid recaptcha', 
                'warranty' => 1, 'tab' => 'warranty']);
    
            }else{
                if ($request->mitra != null)
                {
                    $data = AllProduct::select("id")
                    ->where("MITRA","LIKE","%{$request->mitra}%")
                    ->where("Serial Number","=", $request->serialnumber)->take(1)
                    ->get();
                }
                else
                {
                    $data = AllProduct::select("id")
                    ->where("Serial Number","=", $request->serialnumber)->take(1)
                    ->get();
                }

                if ($data->count() > 0)
                {
                    $productinfo = getProductInfoDetail($data[0]->id, '');
                    return view('helpdesk.index',[
                        'tab'=>'warranty',
                        'info'=>json_encode(strip_tags(str_replace('<br>', 'br', $productinfo)))
                    ]);
                    }
                else
                {
                    return view('helpdesk.index',[
                        'tab'=>'warranty',
                        'info'=>json_encode("Tool tidak ditemukan")
                    ]);
        
                }
            }
        }
        else
        {
            $validator = Validator::make($request->all(), [
                'captcha' => 'required|captcha'
             ]);
       
            if ($validator->fails()) {
                return redirect()->Back()->withInput()->withErrors(['g-recaptcha-service'=>'Invalid recaptcha', 
                'service' => 1, 'tab' => 'service']);
            }else{
                $data = AllProduct::select("id")
                ->where("MITRA","LIKE","%{$request->mitraservice}%")
                ->where("Serial Number","=", $request->serialnumberservice)->take(1)
                ->get();
    
                if ($data->count() > 0)
                {
                    $totalRecords =  CheckBook::
                    where('check_books.allproduct_id', '=', $data[0]->id)
                    ->whereNotIn('check_books.repair_status_id', [5,6])
                    ->count();
        
                    if ($totalRecords > 0)
                    {
                        return view('helpdesk.index',[
                            'tab'=>'service',
                            'info'=>'exist'
                        ]);
                    }
                    else
                    {
                        $newcheckbookid=CheckBook::latest('checkbook_id')->first();
                
                        $newcheckbook = CheckBook::create([
                            'checkbook_id'=>$newcheckbookid->checkbook_id + 1,
                            'check_in_date'=> Carbon::now()->toDateTimeString(),
                            'pic_name'=> $request->picname,
                            'pic_no'=> $request->picmobile,
                            'problem_desc'=> $request->problem_desc,
                            'repair_status_id'=> 9,
                            'work_order_status_id' => 5,
                            'allproduct_id'=> $data[0]->id
                        ]);
    
                        return view('helpdesk.index',[
                                    'tab'=>'service',
                                    'info'=>'success'
                                ]);
                    }
                        
                }
                else
                {
                    return view('helpdesk.index',[
                        'tab'=>'service',
                        'info'=>'notfound'
                    ]);
        
                }
            } 
        }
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
    }

    public function reloadCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }
    
    public function reloadCaptchaService()
    {
        return response()->json(['captchaservice'=> captcha_img()]);
    }
}
