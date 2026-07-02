<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Pesanan;          
use App\Models\DetailPesanan;

class PesananController extends Controller
{
  
    public function index(Request $request)
    {
        $tanggal = Carbon::now('Asia/Jakarta')->toDateString();

        $menus = DB::table('menus as m')
            ->join('hargas as h', 'h.menu_id', '=', 'm.id')
            ->join('stoks as s', 's.menu_id', '=', 'm.id')
            ->leftJoin(DB::raw("(SELECT d.menu_id, SUM(d.jumlah) AS terjual
                                FROM detail_pesanans d
                                JOIN pesanans p ON p.id = d.pesanan_id
                                WHERE p.tanggal = '$tanggal'
                                GROUP BY d.menu_id) dp"), 'dp.menu_id', '=', 'm.id')
            ->where('s.tanggal', $tanggal)
            ->whereNull('h.tanggal_akhir')

            ->when($request->nama_menu, function ($query) use ($request) {
                $query->where('m.nama_menu', 'LIKE', '%' . $request->nama_menu . '%');
            })

            ->select(
                'm.id',
                'm.nama_menu',
                'h.harga',
                's.jumlah_stok',
                DB::raw('COALESCE(dp.terjual,0) as terjual'),
                DB::raw('s.jumlah_stok - COALESCE(dp.terjual,0) as sisa')
            )
            ->orderBy('m.nama_menu')
            ->paginate(5)
            ->withQueryString(); 

        return view('transaction.pesanan', compact('menus', 'tanggal'));
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $tanggal = Carbon::now('Asia/Jakarta')->toDateString();
            $now = Carbon::now('Asia/Jakarta');
            $lastNumber = Pesanan::whereDate('tanggal', $tanggal)->count() + 1;


            $kembalian = $request->status_pembayaran == 1 ? max(0, $request->bayar - $request->total): 0;

            $pesanan = Pesanan::create([
                'kode_pesanan'      => 'APR/ORDR/' . $now->format('d') . '/' . $now->format('Y') . '/' . $lastNumber,
                'user_id'           => 1,
                'customer'          => $request->customer,
                'status_pembayaran' => $request->status_pembayaran,
                'total'             => $request->total,
                'total_item'        => $request->total_item,
                'total_bayar'       => $request->bayar,
                'total_gram'        => $request->total_gram,
                'kembalian'         => $kembalian,
                'tanggal'           => $tanggal,
            ]);

            foreach ($request->items as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id, 
                    'user_id' => 1,
                    'menu_id' => $item['menu_id'],
                    'nama_menu' => $item['nama_menu'],
                    'jumlah' => $item['qty'],
                    'harga_per_kg' => $item['harga'],
                    'berat_gram' => $item['gram'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pesanan berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }




}