<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\Storage;

class ReceiptController extends Controller
{
    public function exportReceipt()
    {
        $data = [
            'image' => base64_encode(Storage::disk('public')->get('image1.jpg'))
        ];

        $pdf = PDF::loadView('pdf.receipt', $data)
        ->setPaper('legal');
        return $pdf->stream();
    }
}
