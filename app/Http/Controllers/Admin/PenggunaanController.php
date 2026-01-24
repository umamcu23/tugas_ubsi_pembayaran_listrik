<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penggunaan;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class PenggunaanController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('nama_pelanggan')->get();
        return view('admin.penggunaan.index', compact('pelanggan'));
    }

    /**
     * 🔹 DATATABLES
     */
    public function data()
    {
        $query = Penggunaan::with('pelanggan','tagihan');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('pemakaian', function ($row) {
                return $row->meter_akhir - $row->meter_awal;
            })
            ->editColumn('bulan', function ($row) {
                return Carbon::create()
                    ->month($row->bulan)
                    ->translatedFormat('F');
            })
            ->addColumn('aksi', function ($row) {
                
                if ($row->tagihan->status == 'SUDAH BAYAR') {
                    return '
                        <div class="d-flex justify-content-center gap-1">
                            <span class="badge bg-success">✔ LUNAS</span>
                        </div>
                    ';
                }

                return '
                    <div class="d-flex justify-content-center gap-1">
                        <button class="btn btn-sm btn-warning"
                            onclick="edit('.$row->id_penggunaan.')">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger"
                            onclick="hapus('.$row->id_penggunaan.')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['aksi','bulan'])
            ->make(true);
    }

    /**
     * 🔹 SIMPAN PENGGUNAAN + AUTO TAGIHAN
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'meter_awal' => 'required|integer',
            'meter_akhir' => 'required|integer|gt:meter_awal',
        ]);

        // ❗ Cegah duplikasi bulan
        $exists = Penggunaan::where([
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ])->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Penggunaan bulan ini sudah diinput'
            ], 422);
        }

        $penggunaan = Penggunaan::create($request->only([
            'id_pelanggan',
            'bulan',
            'tahun',
            'meter_awal',
            'meter_akhir',
        ]));

        // 🔥 AUTO BUAT TAGIHAN
        Tagihan::create([
            'id_penggunaan' => $penggunaan->id_penggunaan,
            'id_pelanggan' => $request->id_pelanggan,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'jumlah_meter' => $penggunaan->meter_akhir - $penggunaan->meter_awal,
            'status' => 'BELUM BAYAR',
        ]);

        return response()->json(['message' => 'Penggunaan & tagihan berhasil dibuat']);
    }

    public function destroy($id)
    {
        Penggunaan::findOrFail($id)->delete();
        return response()->json([
            'message' => 'Data penggunaan berhasil dihapus'
        ]);
    }
}
