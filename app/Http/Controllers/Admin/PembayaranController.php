<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pelanggan;
use App\Models\Penggunaan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{

     public function index()
    {
        $pembayaran = Pembayaran::all();
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function data()
    {

        return DataTables::of(
            Pembayaran::with(['pelanggan.tarif','user','tagihan'])
        )
        ->addIndexColumn()

        ->addColumn('bulan_nama', function ($row) {
            return \Carbon\Carbon::create()
                ->month($row->bulan_bayar)
                ->translatedFormat('F');
        })

        ->editColumn('tanggal_pembayaran', function ($row) {
            return \Carbon\Carbon::parse($row->tanggal_pembayaran)
                ->format('d-m-Y');
        })

        ->editColumn('total_bayar', function ($row) {
            $totalBayar = $row->biaya_admin + $row->total_bayar;
            return 'Rp ' . number_format($totalBayar, 0, ',', '.');
        })
        ->addColumn('aksi', function ($row) {
            return '
                <button class="btn btn-sm btn-success"
                    onclick="cetakStruk('.$row->id_pembayaran.')"
                    title="Cetak Struk Pembayaran">
                    <i class="bi bi-printer"></i>
                    Cetak
                </button>
            ';
        })


        ->rawColumns(['aksi'])
        ->make(true);

    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan'
        ]);

        DB::transaction(function () use ($request) {

            $tagihan = Tagihan::with([
                'penggunaan',
                'pelanggan.tarif'
            ])->findOrFail($request->id_tagihan);

            // Ambil data dasar
            $jumlahMeter = $tagihan->jumlah_meter;
            $tarifPerKwh = $tagihan->pelanggan->tarif->tarifperkwh;

            // Hitung total
            $totalBayar  = $jumlahMeter * $tarifPerKwh;
            $biayaAdmin  = 2500; // bisa diubah nanti

            Pembayaran::create([
                'id_tagihan'         => $tagihan->id_tagihan,
                'id_pelanggan'       => $tagihan->id_pelanggan,
                'tanggal_pembayaran' => now(),
                'bulan_bayar'        => $tagihan->bulan, // pastikan kolom ini ada di tagihan
                'biaya_admin'        => $biayaAdmin,
                'total_bayar'        => $totalBayar,
                'id_user'            => auth()->guard('admin')->user()->id_user, // user login
            ]);

            $tagihan->update([
                'status' => 'SUDAH BAYAR'
            ]);
        });

        return response()->json([
            'message' => 'Pembayaran berhasil, tagihan telah lunas'
        ]);
    }

    public function cetak($id)
    {
        $pembayaran = Pembayaran::with([
            'pelanggan',
            'tagihan.penggunaan',
            'user'
        ])->findOrFail($id);

        return view('admin.pembayaran.cetak', compact('pembayaran'));
    }

}
