<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GambarAlat;

class GambarAlatApiController extends Controller
{
    // GET /api/gambar-alat
    public function index()
    {
        return response()->json(GambarAlat::all(), 200);
    }

    // POST /api/gambar-alat
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat'   => 'required|string|max:255',
            'nomor_seri'  => 'required|string|max:100',
            'foto_alat'   => 'nullable|string'
        ]);

        $alat = GambarAlat::create($data);

        return response()->json([
            'message' => 'Data alat berhasil ditambahkan',
            'data'    => $alat
        ], 201);
    }

    // PUT /api/gambar-alat/{id}
    public function update(Request $request, $id)
    {
        $alat = GambarAlat::findOrFail($id);

        $alat->update($request->only([
            'nama_alat',
            'nomor_seri',
            'foto_alat'
        ]));

        return response()->json([
            'message' => 'Data alat berhasil diperbarui',
            'data'    => $alat
        ], 200);
    }

    // DELETE /api/gambar-alat/{id}
    public function destroy($id)
    {
        GambarAlat::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Data alat berhasil dihapus'
        ], 200);
    }
}
