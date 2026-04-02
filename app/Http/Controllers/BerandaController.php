<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        // 1. Mengambil data statistik dari database
        $totalPenduduk = DB::table('farmers')->count();
        $pendudukDisetujui = DB::table('farmers')->where('status', 'true')->count();
        $totalKelompokTani = DB::table('farmer_groups')->count();
        $totalBantuan = DB::table('farmers_grant_aids')->count();

        // 2. Mengambil 5 Riwayat Bantuan Terakhir
        // Catatan: Sesuaikan nama tabel 'farmers_grant_aids' jika berbeda di database-mu
        $riwayatBantuan = DB::table('farmers_grant_aids')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        // 3. Mengirim data ke halaman view 'beranda'
        return view('beranda', compact(
            'totalPenduduk', 
            'pendudukDisetujui', 
            'totalKelompokTani', 
            'totalBantuan',
            'riwayatBantuan'
        ));
    }
}