<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\Barang;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return new ApiResource($barang, true, 'Data Berhasil Ditampilkan');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_barang' => 'required|string|max:10|unique:barangs,kd_barang',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $barang = Barang::create($request->all());
        return new ApiResource($barang, true, 'Data Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $barang = Barang::find($id);
        return new ApiResource($barang, true, 'Data Berhasil Ditampilkan');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        if(is_null($barang)){
            return response()->json(['message' => 'Data Tidak Diterima'], 404);
        }

        $validator = Validator::make($request->all(), [
            'kd_barang' => 'nullable|string',
            'nama_barang' => 'nullable|string',
            'harga_barang' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $barang->update([
            'kd_barang' => $request->kd_barang ?? $barang->kd_barang,
            'nama_barang' => $request->nama_barang ?? $barang->nama_barang,
            'harga_barang' => $request->harga_barang ?? $barang->harga_barang,
        ]);
        return new ApiResource($barang, true, 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);
        $barang->delete();
        return new ApiResource(null, true, 'Data Berhasil Dihapus');
    }


}
