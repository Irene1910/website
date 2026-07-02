<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;

class ListPesananController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Pesanan::query();

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $list_pesanans = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('/transaction/list_pesanan', compact('list_pesanans'));
    }
}