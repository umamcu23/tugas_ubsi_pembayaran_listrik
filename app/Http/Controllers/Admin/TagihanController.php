<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Pelanggan;
use App\Models\Penggunaan;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class TagihanController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        $penggunaan = Penggunaan::all();

        return view('admin.tagihan.index', compact('pelanggan', 'penggunaan'));
    }

   public function data()
    {
        return DataTables::of(
            Tagihan::with(['pelanggan.tarif', 'penggunaan'])
        )
        ->addIndexColumn()
        ->editColumn('bulan', function ($row) {
            return Carbon::create()
                ->month($row->bulan)
                ->translatedFormat('F');
        })

        ->addColumn('total_bayar', function ($row) {
            return 'Rp ' . number_format(
                $row->penggunaan->jumlah_meter
                * $row->pelanggan->tarif->harga_per_kwh,
                0, ',', '.'
            );
        })

        ->addColumn('status_label', function ($row) {
            return $row->status === 'SUDAH BAYAR'
                ? '<span class="badge bg-success">Sudah Bayar</span>'
                : '<span class="badge bg-warning text-dark">Belum Bayar</span>';
        })

        ->addColumn('aksi', function ($row) {
            if ($row->status === 'SUDAH BAYAR') {
                return '<span class="badge bg-success">✔ LUNAS</span>';
            }

            return '
                <button class="btn btn-sm btn-primary"
                    onclick="bayar('.$row->id_tagihan.')">
                    <i class="bi bi-cash"></i> Bayar
                </button>
            ';
        })

        ->rawColumns(['status_label','aksi','bulan'])
        ->make(true);
    }



    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'bulan' => 'required|numeric|min:1|max:12',
            'tahun' => 'required|digits:4',
            'jumlah_meter' => 'required|numeric|min:0',
        ]);

        Tagihan::create([
            'id_penggunaan' => auth()->guard('admin')->user()->id_user,
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'jumlah_meter' => $request->jumlah_meter,
            'status' => 'BELUM BAYAR',
        ]);

        return response()->json(['message' => 'Tagihan berhasil ditambahkan']);
    }

    /**
     * GET /tagihan/{id}
     */
    public function edit($id)
    {
        $tagihan = Tagihan::with(['pelanggan.tarif', 'penggunaan'])
            ->findOrFail($id);

        return response()->json([
            'id_tagihan' => $tagihan->id_tagihan,
            'nama_pelanggan' => $tagihan->pelanggan->nama_pelanggan,
            'bulan_nama' => \Carbon\Carbon::create()
                ->month($tagihan->bulan)
                ->translatedFormat('F'),
            'jumlah_meter' => $tagihan->jumlah_meter,
            'tarif_per_kwh' => $tagihan->pelanggan->tarif->tarifperkwh,
            'total_bayar' =>
                $tagihan->jumlah_meter
                * $tagihan->pelanggan->tarif->tarifperkwh
        ]);
    }

    /**
     * PUT /tagihan/update/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah_meter' => 'required|numeric|min:0',
            'status' => 'required|in:BELUM BAYAR,SUDAH BAYAR'
        ]);

        Tagihan::where('id_tagihan', $id)->update([
            'jumlah_meter' => $request->jumlah_meter,
            'status' => $request->status,
        ]);

        return response()->json(['message' => 'Tagihan berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Tagihan::findOrFail($id)->delete();
        return response()->json(['message' => 'Tagihan berhasil dihapus']);
    }

    public function bayar($id)
    {
        $tagihan = Tagihan::findOrFail($id);

        if ($tagihan->status === 'LUNAS') {
            return response()->json([
                'message' => 'Tagihan sudah lunas'
            ], 400);
        }

        $tagihan->update([
            'status' => 'LUNAS'
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil'
        ]);
    }

}
