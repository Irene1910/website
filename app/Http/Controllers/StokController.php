<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class StokController extends Controller
{
    public function index(Request $request){
        $tanggal = Carbon::now('Asia/Jakarta')->toDateString();
        $now = Carbon::now('Asia/Jakarta');

        $stoks = DB::table('stoks as stok')
            ->select('stok.*')
            ->join(DB::raw('(SELECT menu_id, MAX(tanggal) as max_tanggal FROM stoks GROUP BY menu_id) as s2'), function($join){
                $join->on('stok.menu_id', '=', 's2.menu_id')
                    ->on('stok.tanggal', '=', 's2.max_tanggal');
            })
            ->get();

        foreach ($stoks as $stok) {
            if ($stok->jumlah_stok >= 0 && $stok->tanggal != $tanggal) {
                DB::table('stoks')->insert([
                    'menu_id'     => $stok->menu_id,
                    'jumlah_stok' => $stok->jumlah_stok,
                    'tanggal'     => $tanggal,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);

                if ($stok->jumlah_stok > 0) {
                    $namaMenu = DB::table('menus')
                        ->where('id', $stok->menu_id)
                        ->value('nama_menu');

                    DB::table('log_stoks')->insert([
                        'nama_menu'  => $namaMenu,
                        'tipe'       => 1,
                        'deskripsi'  => 'Stok sisa otomatis diperbarui',
                        'jumlah'     => $stok->jumlah_stok,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                
                }

                
            }
        }

        $stoks = DB::table('menus')
            ->join('stoks', 'stoks.menu_id', '=', 'menus.id')
            ->select('stoks.id', 'menus.nama_menu', 'stoks.jumlah_stok', 'stoks.tanggal')
            ->where('stoks.tanggal', $tanggal)
            ->orderBy('menus.nama_menu')
            ->paginate(10);

        return view('master/stok', compact('stoks'));
    }


    
    public function update(Request $request) {
        $menuId = $request->menu_id;
        $tanggal = Carbon::now('Asia/Jakarta');

        $request->validate([
            'jumlah_stok' => 'required|integer|min:0',
        ]);

        $stok = DB::table('stoks')
            ->join('menus', 'menus.id', '=', 'stoks.menu_id')
            ->where('stoks.id', $menuId)
            ->select('menus.nama_menu')
            ->first();

        $namaMenu = $stok ? $stok->nama_menu : null;

        DB::table('stoks')
            ->where('id', $menuId)
            ->update([
                'jumlah_stok' => $request->jumlah_stok,
                'updated_at' => $tanggal,
            ]);

        if($request->jumlah_stok > 0){
            DB::table('log_stoks')->insert([
                'nama_menu' => $namaMenu,
                'tipe'      => 2,
                'deskripsi' => 'Stok telah diperbarui',
                'jumlah'    => $request->jumlah_stok,
                'created_at'=> $tanggal,
                'updated_at'=> $tanggal,
            ]);
        }

        return redirect('/stok')->with('success', 'Stok berhasil diupdate');
    }



    public function riwayat_stok(Request $request)
    {
        $query = DB::table('log_stoks');

        if ($request->filled('nama_menu')) {
            $query->where('nama_menu', 'like', '%' . $request->nama_menu . '%');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('created_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        $riwayat = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('/master/riwayat_stok', compact('riwayat'));
    }

}