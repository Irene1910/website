<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class HargaController extends Controller
{
    //
   public function index(Request $request)
{
    $query = DB::table('menus')
        ->join('hargas', 'hargas.menu_id', '=', 'menus.id')
        ->whereNull('hargas.tanggal_akhir') 
        ->select(
            'hargas.id',
            'menus.nama_menu',
            'hargas.harga',
            'hargas.tanggal_awal',
            'hargas.tanggal_akhir'
        )
        ->orderBy('menus.nama_menu', 'ASC');

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('menus.nama_menu', 'like', "%{$search}%");
    }

    $hargas = $query->paginate(10)->withQueryString(); 

    return view('master/harga', compact('hargas'));
}


    public function update(Request $request)
    {
        $request->validate([
            'menu_id'     => 'required',
            'update_harga' => 'required|numeric|min:0',
        ]);


        $tanggal = Carbon::now('Asia/Jakarta')->toDateString();

        DB::table('hargas')
            ->where('id', $request->menu_id)
            ->where('tanggal_akhir', NULL)
            ->update([
                'tanggal_akhir' => $tanggal
            ]);

        $menuId = DB::table('hargas')
            ->where('id', $request->menu_id)
            ->value('menu_id');

        DB::table('hargas')->insert([
            'menu_id'       => $menuId,
            'harga'         => $request->update_harga,
            'tanggal_awal'  => $tanggal,
            'tanggal_akhir' => null,
            'created_at'    => Carbon::now('Asia/Jakarta'),
            'updated_at'    => Carbon::now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Harga berhasil diperbarui');
    }

    public function history_harga(Request $request)
    {
        $menuId = $request->menu_id;

        $history = DB::table('hargas')
            ->join('menus', 'menus.id', '=', 'hargas.menu_id')
            ->where('hargas.menu_id', $menuId)
            ->select(
                'menus.nama_menu',
                'hargas.harga',
                'hargas.tanggal_awal',
                'hargas.tanggal_akhir',
                'hargas.created_at'
            )
            ->orderBy('hargas.tanggal_awal', 'DESC')
            ->get();
        
        return response()->json($history);
    }

}