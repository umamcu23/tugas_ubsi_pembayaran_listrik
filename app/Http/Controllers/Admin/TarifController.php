<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class TarifController extends Controller
{
    public function index()
    {
        return view('admin.tarif.index');
    }

    public function data()
    {
        return DataTables::of(Tarif::query()->orderBy('tarifperkwh','asc')->orderBy('daya','asc'))
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {
                return '
                    <div class="d-flex justify-content-center gap-1">
                        <button class="btn btn-sm btn-warning"
                            onclick="edit('.$row->id_tarif.')"
                            title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger"
                            onclick="hapus('.$row->id_tarif.')"
                            title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'daya' => 'required|max:20',
            'tarifperkwh' => 'required|numeric'
        ]);

        Tarif::create([
            'daya' => $request->daya,
            'tarifperkwh' => $request->tarifperkwh,
        ]);

        return response()->json(['message' => 'Tarif berhasil ditambahkan']);
    }

    /**
     * 🔥 ROUTE: GET /tarif/{id}
     * Dipakai AJAX untuk edit
     */
    public function edit($id)
    {
        return Tarif::findOrFail($id);
    }

    /**
     * 🔥 ROUTE: PUT /tarif/update/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'daya' => 'required|max:20',
            'tarifperkwh' => 'required|numeric'
        ]);

        Tarif::where('id_tarif', $id)->update([
            'daya' => $request->daya,
            'tarifperkwh' => $request->tarifperkwh,
        ]);

        return response()->json(['message' => 'Tarif berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Tarif::findOrFail($id)->delete();
        return response()->json(['message' => 'Tarif berhasil dihapus']);
    }
}
