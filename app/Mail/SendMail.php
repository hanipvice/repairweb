<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\CheckBook;
use Illuminate\Http\Request;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
  
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }
  
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //dd($this->testing);
        $toemail = array_map('trim', explode(',', $this->details["toemail"]));
        $ccemail = array_map('trim', explode(',', $this->details["ccemail"]));
        //dd($toemail);
        //dd($this->details["toemail"]);
        /*
        Mail::send('emails.mail', $data, 
        function($message) use ($to_name, $to_email) {
            $message->to($to_email, $to_name)->subject('Laravel Test Mail');
            $message->from('abdul.wahab@telemedia.id','Test Mail');
        });
        */
        $totalRecords =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->count();

        $records  =  CheckBook:: 
                leftjoin('work_orders', 'check_books.checkbook_id', '=', 'work_orders.checkbook_id')
                ->leftjoin('work_order_statuses', 'check_books.work_order_status_id', '=', 'work_order_statuses.id')
                ->leftjoin('officers as offsales', 'check_books.officer_id', '=', 'offsales.id')
                ->leftjoin('repair_statuses', 'check_books.repair_status_id', '=', 'repair_statuses.id')
                ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
                ->leftjoin('warranty_statuses as ws', 'check_books.warranty_status_id', '=', 'ws.id')
                ->leftjoin('allproduct', 'check_books.allproduct_id', '=', 'allproduct.id')
                ->leftjoin('types', 'check_books.type_id', '=', 'types.id')
                ->where('check_books.check_out_date', '=', '')
                ->orWhereNull('check_books.check_out_date')
                ->whereNotIn('check_books.repair_status_id', [5,6])
                ->select( 'check_books.checkbook_id as id', 'check_books.check_in_date', 
                    'allproduct.MERK as brand_name','types.type_unit', 'allproduct.NAMA ITEM as model', 'allproduct.Serial Number as unit_sn',
                    'work_orders.wo_no','work_orders.wo_date','work_orders.invoice_number',
                    'check_books.battery_sn', 'check_books.adaptors', 'check_books.others', 'offsales.staff_name as cbstaff_name',
                    'check_books.problem_desc', 'check_books.action_plan',
                    'check_books.target_date_completion', 'repair_statuses.status as crstatus', 'repair_statuses.background_color as backcolor', 'repair_statuses.color as color',
                    'payment_statuses.status as payment_status', 'work_order_statuses.status as wstatus',
                    'ws.status as wsstatus', 'allproduct.MITRA as mitra')   
                //->take(5)  
                ->get();

        //return $this->subject($this->details["subjectemail"])->to('moektie@gmail.com', '')->from('repair@telemedia.id','Instrument Support Team')
                //->cc($ccemail, '')

        return $this->subject($this->details["subjectemail"])->to($toemail, '')->from('repair@telemedia.id','Instrument Support Team')
                    ->cc($ccemail, '')

        //return $this->subject('Repair Status Report')->to(explode(',', $this->details["toemail"]), '')->from('abdul.wahab@telemedia.id','Instrument Support Team')
                    ->view('repairstatusreport.repairprint',[
                        'content'=>$this->details["bodyemail"],
                        'records'=>$records,
                        "totalRecords" => $totalRecords
                    ]);
                    //->attach(public_path('wo/459/invoice.pdf'), [
                    //    'as' => 'invoice.pdf',
                    //    'mime' => 'application/pdf',
                    //]);
                    
    }
}
