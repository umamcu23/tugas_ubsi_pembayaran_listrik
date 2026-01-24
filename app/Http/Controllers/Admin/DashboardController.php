<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Tarif;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan   = Pelanggan::count();
        $totalTarif       = Tarif::count();
        $totalTagihan     = Tagihan::count();

        $totalPendapatan = Pembayaran::sum(
            DB::raw('total_bayar + biaya_admin')
        );


        return view('auth.admin.dashboard', compact(
            'totalPelanggan',
            'totalTarif',
            'totalTagihan',
            'totalPendapatan'
        ));
    }
}
