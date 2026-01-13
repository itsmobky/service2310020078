<?php

namespace App\Http\Controllers;

use App\Models\Waktukuliah;
use Illuminate\Http\Request;

class WaktukuliahController extends Controller
{
    public function index()
    {
        return response()->json(Waktukuliah::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => 'required|string',
            'id_waktu' => 'required|string',
            'ruang' => 'required|string',

            'kode_pupuk' => 'required|string|max:5',
            'nama_pupuk' => 'required|string|max:30',
            'jumlah' => 'required|integer',
        ]);

        $data = WaktuKuliah::create($validated);

        return response()->json([
            'message' => 'Data waktu kuliah berhasil disimpan',
            'data' => $data
        ], 201);
    }


    public function show($id)
    {
        return response()->json(Waktukuliah::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $waktu = WaktuKuliah::findOrFail($id);

        $validated = $request->validate([
            'hari' => 'sometimes|required|string',
            'id_waktu' => 'sometimes|required|string',
            'ruang' => 'sometimes|required|string',

            'kode_pupuk' => 'sometimes|required|string|max:5',
            'nama_pupuk' => 'sometimes|required|string|max:30',
            'jumlah' => 'sometimes|required|integer',
        ]);

        $waktu->update($validated);

        return response()->json([
            'message' => 'Data waktu kuliah berhasil diupdate',
            'data' => $waktu
        ]);
    }

    public function destroy($id)
    {
        $waktu = Waktukuliah::findOrFail($id);
        $waktu->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
