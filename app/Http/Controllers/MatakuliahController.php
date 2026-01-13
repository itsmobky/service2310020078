<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        return response()->json(Matakuliah::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah' => 'required|string',
            'sks' => 'required|integer',
            'jenis_perkuliahan' => 'required|string',
        ]);

        $data = Matakuliah::create($validated);

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ], 201);
    }

    public function show($id)
    {
        return response()->json(Matakuliah::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        $validated = $request->validate([
            'mata_kuliah' => 'sometimes|required|string',
            'sks' => 'sometimes|required|integer',
            'jenis_perkuliahan' => 'sometimes|required|string',
        ]);

        $matakuliah->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $matakuliah
        ]);
    }

    public function destroy($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
