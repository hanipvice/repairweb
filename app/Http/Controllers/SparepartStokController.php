<?php

namespace App\Http\Controllers;

use App\Support\Sparepart\StokQuery;

/**
 * Layar stok sparepart. Semua angka stok datang dari StokQuery; controller ini
 * tidak menghitung sendiri.
 */
class SparepartStokController extends Controller
{
    public function stok()
    {
        return view('sparepart.stok', ['daftarJenis' => StokQuery::ringkasan()]);
    }

    public function perluDipesan()
    {
        return view('sparepart.perlu-dipesan', ['daftarJenis' => StokQuery::perluDipesan()]);
    }
}
