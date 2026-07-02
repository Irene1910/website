<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Stok;
use App\Models\Harga;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = Carbon::now('Asia/Jakarta')->toDateString();

        $query = DB::table('menus')
            ->join('stoks', 'stoks.menu_id', '=', 'menus.id')
            ->join('hargas', 'hargas.menu_id', '=', 'menus.id')
            ->whereNull('hargas.tanggal_akhir')
            ->select(
                'stoks.id',
                'menus.nama_menu',
            )
            ->orderBy('menus.nama_menu', 'ASC')
            ->groupBy('menus.nama_menu');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('menus.nama_menu', 'like', "%{$search}%");
        }

        $menus = $query->paginate(10)->withQueryString();

        return view('master/menu', compact('menus'));
    }



    public function store(Request $request)
    {
        $tanggal = Carbon::now('Asia/Jakarta')->toDateString();

        $menu = Menu::create([
            'nama_menu' => $request->nama_menu,
        ]);

        $menu->stoks()->create([
            'jumlah_stok' => 0,
            'tanggal' => $tanggal,
        ]);

        $menu->hargas()->create([
            'harga' => $request->harga,
            'tanggal_awal' => $tanggal,
            'tanggal_akhir' => null,
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }
}