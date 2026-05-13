<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    
    public function index(){
        $testing = "yahoo sfsdf sdf sdsf";
        $details = [
            'title' => 'Work Order Email',
            'body' => 'Berikut Workorder anda',
            'name' => 'muktikjkj'
        ];
   
        Mail::send(new \App\Mail\SendMail($details, $testing));
   

        /*
            $to_name = 'Mukti';
            $to_email = 'moektie@gmail.com';
            $data = array('name'=>"Ogbonna Vitalis(sender_name)", "body" => "A test mail");
            Mail::send('emails.mail', $data, 
                function($message) use ($to_name, $to_email) {
                    $message->to($to_email, $to_name)->subject('Laravel Test Mail');
                    $message->from('abdul.wahab@telemedia.id','Test Mail');
                });
        */
        //return redirect()->route('dashboard');
        dd("Email sudah terkirim.");

	}
}