<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPesanan extends Controller
{
    //
    public function index(Request $request){
        $id = $request->id_pesanan;
        
        $pesanan = DB::table('pesanans')
            ->where('id', $id)
            ->first();

        $detail = DB::table('detail_pesanans')
            ->where('pesanan_id', $id)
            ->get();

        return view('transaction.detail_pesanan', compact('pesanan', 'detail'));
    }
}