<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\LoanBook;
use Illuminate\Http\Request;

class SendLoanMail extends Mailable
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
        $totalRecords =  LoanBook::
            leftjoin('loan_statuses', 'loan_books.loan_status_id', '=', 'loan_statuses.id')
            ->leftjoin('allproduct', 'loan_books.allproduct_id', '=', 'allproduct.id')
            ->whereNotIn('loan_books.loan_status_id', [2])
            ->count();
            
        $records  =  LoanBook:: 
            leftjoin('loan_statuses', 'loan_books.loan_status_id', '=', 'loan_statuses.id')
            ->leftjoin('allproduct', 'loan_books.allproduct_id', '=', 'allproduct.id')
            ->whereNotIn('loan_books.loan_status_id', [2])
            ->select( 'loan_books.loanbook_id as id', 'loan_books.kelengkapan', 'loan_books.peminjam', 'loan_books.allproduct_id', 'loan_books.type_id', 
                'loan_books.peminjam_date', 'loan_books.pengirim', 'loan_books.kembali_date', 'loan_books.penerima',
                'loan_statuses.id as idloan', 'loan_statuses.status as crstatus', 'loan_statuses.background_color as backcolor', 'loan_statuses.color as color', 
                'allproduct.MERK', 'allproduct.Brand', 'allproduct.MITRA as mitra', 'allproduct.Serial Number as serialnumber')   
            //->take(5)  
            ->get();

        //return $this->subject($this->details["subjectemail"])->to('moektie@gmail.com', '')->from('repair@telemedia.id','Instrument Support Team')
                //->cc($ccemail, '')

        return $this->subject($this->details["subjectemail"])->to($toemail, '')->from('repair@telemedia.id','Instrument Support Team')
                    ->cc($ccemail, '')

        //return $this->subject('Repair Status Report')->to(explode(',', $this->details["toemail"]), '')->from('abdul.wahab@telemedia.id','Instrument Support Team')
                    ->view('loanstatusreport.loanprint',[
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
