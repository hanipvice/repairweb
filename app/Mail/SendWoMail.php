<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CheckBook;
use Illuminate\Http\Request;
use App\Models\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SendWoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
  
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details, $emails, $id)
    {
        $workorder=WorkOrder::join('check_books', 'work_orders.checkbook_id', '=', 'check_books.checkbook_id')
        ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
        ->leftjoin('officers as offwo', 'work_orders.prepared_by_id', '=', 'offwo.id')
        ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
        ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
        ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
        ->leftjoin('repair_categories', 'check_books.repair_category_id', '=', 'repair_categories.id')
        ->select(   'work_orders.*', 'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 
                    'check_books.problem_desc', 'check_books.action_plan', 'ws.status as wstatus', 
                    'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                    'allproduct.Warranty Date as warranty_exp_date', 'work_orders.domestic_shipment_price', 'check_books.check_out_date',
                    'work_orders.domestic_shipment_description','work_orders.foreign_shipment_price', 'work_orders.foreign_shipment_description',
                    'allproduct.MITRA as customer_name', 'repair_categories.category', 'offwo.staff_name', 'offsales.staff_name as cbstaff_name')
        ->where('check_books.checkbook_id', '=', $id)
        ->first();
        
        $wo_no = ($workorder->wo_no == "" || $workorder->wo_no == null) ? '' : '_'.str_replace("/", "_", $workorder->wo_no);
        $customer_name = ($workorder->customer_name == "" || $workorder->customer_name == null) ? '' : '_'.$workorder->customer_name;
        $brand_name = ($workorder->brand_name == "" || $workorder->brand_name == null) ? '' : '_'.$workorder->brand_name;
        $model = ($workorder->model == "" || $workorder->model == null) ? '' : '_'.$workorder->model;
        $unit_sn = ($workorder->unit_sn == "" || $workorder->unit_sn == null) ? '' : '_'.$workorder->unit_sn;
        $wo_date = ($workorder->wo_date == "" || $workorder->wo_date == null) ? '' : '_'.str_replace("-", " ", $workorder->wo_date);
        $filename = 'WO'.trim($wo_no).trim($customer_name).trim($brand_name).trim($model).trim($unit_sn).trim($wo_date).'.pdf'; 
    
        $this->details = [
            'title' => $filename,
            'body' => str_replace('_', '', trim($brand_name)).' '.str_replace('_', '', trim($model)).' '.'S/N '.str_replace('_', '', trim($unit_sn)).' '.str_replace('_', '', trim($customer_name)),
            'name' => 'Instrument Support'
        ];;
        $this->emails = $emails;
        $this->id = $id;
        $this->filename = $filename;
        $this->workorder = $workorder;
    }
  
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //dd($records[0]);
        //dd($this->details['title']);
        $data = [
            'image' => base64_encode(Storage::disk('public')->get('image1.jpg')),               
            'dataworkorder'=> $this->workorder
        ];

        if(!File::exists('wo/'.$this->id)) {

            File::makeDirectory('wo/'.$this->id, $mode = 0755, true, true);    
         }

        $pdf = PDF::loadView('pdf.workorder', $data)//->setOptions(['dpi' => 100, 'defaultFont' => 'arial'])
                ->setPaper('a4')->save('wo/'.$this->id.'/'.$this->filename);;

                //dd('test');
                /*
        if (Storage::exists('public/wo/'.$this->id.'/'.$filename.'.pdf')) {
      
            $contents = Storage::get('public/wo/'.$this->id.'/'.$filename.'.pdf');
            //dd($contents);      
        }
        else
        {
            $data = [               
                'dataworkorder'=> $this->workorder
            ];

        }
        */
        //$emails = [$this->emails];

        $toemail = array_map('trim', explode(',', $this->emails));
        $ccemail = array_map('trim', explode(',', "instrument.support@telemedia.id, anita.putri@telemedia.id, delicia.jeanyka@telemedia.id"));

        //return $this->subject($this->details["title"])->to('moektie@gmail.com', '')->from('repair@telemedia.id','Instrument Support Team')
        //->cc($ccemail, '')

        return $this->subject($this->details['title'])->to($toemail)->from('info@telemedia.id','Instrument Support Team')
                    ->cc($ccemail, '')
                    ->view('workorder.woprint',[
                        'details'=>$this->details
                        ])
                    ->attach(public_path('wo/'.$this->id.'/'.$this->filename), [
                        'as' => $this->filename,
                        'mime' => 'application/pdf',
                    ]);
                    
                    //;
                    //->view('emails.mail');
    }
}
