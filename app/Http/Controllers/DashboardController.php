<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $tanggalSekarang = Carbon::now('Asia/Jakarta')->toDateString();
        $tanggal7HariLalu = Carbon::now('Asia/Jakarta')->subDays(6)->toDateString();

        // Statistik Utama
        $totalPendapatan = Pesanan::whereDate('tanggal', $tanggalSekarang)->sum('total');
        $totalTransaksi = Pesanan::whereDate('tanggal', $tanggalSekarang)->count();
        $totalBelumBayar = Pesanan::whereDate('tanggal', $tanggalSekarang)
                            ->where('status_pembayaran', 0)
                            ->count();
        $totalStokTerjual = DetailPesanan::whereHas('pesanan', function($q) use ($tanggalSekarang) {
            $q->whereDate('tanggal', $tanggalSekarang);
        })->sum('jumlah');

        // Top 5 Items
        $topItems = DetailPesanan::select('nama_menu')
            ->selectRaw('SUM(jumlah) as total_terjual')
            ->whereHas('pesanan', function($q) use ($tanggalSekarang) {
                $q->whereDate('tanggal', $tanggalSekarang);
            })
            ->groupBy('nama_menu')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Data Grafik 7 Hari Terakhir
        $pendapatan7Hari = Pesanan::select(
                DB::raw('DATE(tanggal) as date'), 
                DB::raw('SUM(total) as total')
            )
            ->whereBetween('tanggal', [$tanggal7HariLalu, $tanggalSekarang])
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chartLabels = $pendapatan7Hari->pluck('date'); 
        $chartData = $pendapatan7Hari->pluck('total');    

        return view('dashboard.dashboard', compact(
            'totalPendapatan',
            'totalTransaksi',
            'totalBelumBayar',
            'totalStokTerjual',
            'topItems',
            'chartLabels',
            'chartData'
        ));
    }
}