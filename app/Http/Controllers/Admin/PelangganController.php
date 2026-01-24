<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index()
    {
        $tarif = Tarif::orderBy('tarifperkwh','asc')->orderBy('daya','asc')->get();
        return view('admin.pelanggan.index', compact('tarif'));
    }

    public function data()
    {
        return DataTables::of(Pelanggan::with('tarif'))
            ->addIndexColumn()
            ->addColumn('aksi', function ($row) {

                return '
                    <div class="d-flex justify-content-center gap-1">
                        <button class="btn btn-sm btn-warning"
                                onclick="edit('.$row->id_pelanggan.')"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit Data Pelanggan">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <button class="btn btn-sm btn-danger"
                                onclick="hapus('.$row->id_pelanggan.')"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Hapus Data Pelanggan">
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
        $request->validate(
            [
                'username' => 'required|unique:pelanggan,username',
                'password' => 'required|min:6',
                'nomor_kwh' => 'required|unique:pelanggan,nomor_kwh',
                'nama_pelanggan' => 'required',
                'alamat' => 'required',
                'id_tarif' => 'required',
            ],
            [
                'username.required' => 'Username wajib diisi.',
                'username.unique' => 'Username sudah digunakan, silakan gunakan username lain.',

                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',

                'nomor_kwh.required' => 'Nomor KWH wajib diisi.',
                'nomor_kwh.unique' => 'Nomor KWH sudah terdaftar.',

                'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
                'alamat.required' => 'Alamat wajib diisi.',

                'id_tarif.required' => 'Tarif listrik wajib dipilih.',
            ]
        );


        Pelanggan::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nomor_kwh' => $request->nomor_kwh,
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
            'id_tarif' => $request->id_tarif,
        ]);

        return response()->json(['message' => 'Data berhasil ditambahkan']);
    }

    public function show($id)
    {
        return Pelanggan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'username' => [
                    'required',
                    Rule::unique('pelanggan', 'username')->ignore($id, 'id_pelanggan'),
                ],
                'nomor_kwh' => [
                    'required',
                    Rule::unique('pelanggan', 'nomor_kwh')->ignore($id, 'id_pelanggan'),
                ],
                'nama_pelanggan' => 'required',
                'alamat' => 'required',
                'id_tarif' => 'required',
            ],
            [
                'username.required' => 'Username wajib diisi.',
                'username.unique' => 'Username sudah digunakan oleh pelanggan lain.',

                'nomor_kwh.required' => 'Nomor KWH wajib diisi.',
                'nomor_kwh.unique' => 'Nomor KWH sudah digunakan oleh pelanggan lain.',

                'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
                'alamat.required' => 'Alamat wajib diisi.',

                'id_tarif.required' => 'Tarif listrik wajib dipilih.',
            ]
        );

        $data = [
            'username' => $request->username,
            'nomor_kwh' => $request->nomor_kwh,
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
            'id_tarif' => $request->id_tarif,
        ];

        // 🔐 update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        Pelanggan::where('id_pelanggan', $id)->update($data);

        return response()->json([
            'message' => 'Data pelanggan berhasil diperbarui'
        ]);
    }



    public function destroy($id)
    {
        Pelanggan::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
    public function edit($id)
    {
        return Pelanggan::findOrFail($id);
    }


}
