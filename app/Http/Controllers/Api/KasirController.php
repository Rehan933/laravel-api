<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Http\Controllers\Controller;
use App\Models\kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $Kasir = kasir::all();
        return new ApiResource($Kasir, true, 'Data Berhasil Ditampilkan');
    }

    public function store(Request $request)
    {
        $validator = Validator  ::make($request->all(), [
            'kd_kasir' => 'required|string|max:10|unique:kasirs,kd_kasir',
            'nama_kasir' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['erors' => $validator->errors()], 422);
        }

        $kasir = kasir::create($request->all());
        return new ApiResource($kasir, true, 'Data Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $kasir = Kasir::find($id);
        return new ApiResource($kasir, true, 'Data Berhasil Ditampilkan');
    }

    public function update(Request $request, $id){

        $kasir = Kasir::findOrFail($id);

        if (is_null($kasir)) {
            return response()->json(['message' => 'Data Tidak Diterima'], 404);
        }

        $validator = Validator::make($request->all(), [
            'kd_kasir' => 'nullable|string',
            'nama_kasir' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 442);
        }

        $kasir->update([
            'kd_kasir' => $request->kd_kasir ?? $kasir->kd_kasir,
            'nama_kasir' => $request->nama_kasir ?? $kasir->nama_kasir,
        ]);

        return new ApiResource($kasir, true, 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $kasir = kasir::find($id);
        if (!$kasir) {
            return response()->json(['message' => 'Data Tidak Ditemukan'], 404);
        }
        $kasir->delete();
        return new ApiResource(null, true, 'Data Berhasil Dihapus');
    }
}
