<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ApiResource;
use App\Models\DetailJual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DetailJualController extends Controller
{
    public function index()
    {
        $DetailJual = DetailJual::all();
        return new ApiResource($DetailJual, true, 'Data Berhasil Ditampilkan');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_bon' => 'required|string|exists:juals,no_bon',
            'kd_barang' => 'required|string|exists:barangs,kd_barang',
            'harga' => 'required|numeric|exists:barangs,harga_barang',
            'jumlah' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $detailJual = DetailJual::create($request->all());
        return new ApiResource($detailJual, true, 'Data Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $detailJual = DetailJual::find($id);
        return new ApiResource($detailJual, true, 'Data Berhasil Ditampilkan');
    }

    public function update(Request $request, $id)
    {
        $detailJual = DetailJual::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'no_bon' => 'required|string|exists:juals,no_bon',
            'kd_barang' => 'required|string|exists:barangs,kd_barang',
            'harga' => 'required|numeric|exists:barangs,harga_barang',
            'jumlah' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $detailJual->update($request->all());
        return new ApiResource($detailJual, true, 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $detailJual = DetailJual::find($id);
        $detailJual->delete();
        return new ApiResource(null, true, 'Data Berhasil Dihapus');
    }
}
