<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use App\Models\Jual;
use App\Models\Barang;
use App\Models\DetailJual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JualController extends Controller
{
    public function index()
    {
        $jual = Jual::all();
        return new ApiResource($jual, true, 'Data Berhasil Ditampilkan');
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'no_bon' => 'required|string|unique:juals,no_bon',
            'diskon' => 'required|numeric',
            'bayar' => 'required|numeric',
            'kd_kasir' => 'required|exists:kasirs,kd_kasir',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'barang' => 'required|array',
            'barang.*.kd_barang' => 'required|exists:barangs,kd_barang',
            'barang.*.jumlah' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $total = 0;

        foreach ($request->barang as $item) {
            $barangData = Barang::where('kd_barang', $item['kd_barang'])->first();
            $subtotal = $barangData->harga * $item['jumlah'];
            $total += $subtotal;
        }

        $totalAkhir = $total - $request->diskon;

        $kembali = $request->bayar - $totalAkhir;

        $jual = Jual::create([
            'no_bon' => $request->no_bon,
            'total' => $totalAkhir,
            'diskon' => $request->diskon,
            'bayar' => $request->bayar,
            'kembali' => $kembali,
            'kode_kasir' => $request->kode_kasir,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
        ]);

        foreach ($request->barang as $item) {

            $barangData = Barang::where('kd_barang', $item['kd_barang'])->first();

            DetailJual::create([
                'no_bon' => $request->no_bon,
                'kd_barang' => $item['kd_barang'],
                'harga' => $barangData->harga,
                'jumlah' => $item['jumlah'],
            ]);
        }

        return new ApiResource($jual, true, 'Data Berhasil Ditambah');
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'no_bon'                  => 'nullable|string',
            'kd_kasir'                => 'nullable|string|exists:kasirs,kd_kasir',
            'diskon'                  => 'nullable|numeric',
            'bayar'                   => 'nullable|numeric',
            'kembali'                 => 'nullable|numeric',
            'barang'                  => 'nullable|array',
            'barang.*.kd_barang'      => 'required|string|exists:barangs,kd_barang',
            'barang.*.jumlah'         => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $jual = Jual::find($id);

        if (!$jual) {
            return response()->json(['message' => 'Data Tidak Ditemukan'], 404);
        }

        $jual->update($request->only([
            'no_bon', 'kd_kasir', 'diskon', 'bayar', 'kembali'
        ]));

        if ($request->has('barang')) {
            foreach ($request->barang as $item) {

                $barang = Barang::where('kd_barang', $item['kd_barang'])->first();

                DetailJual::updateOrCreate(
                    [
                        'no_bon'    => $jual->no_bon,
                        'kd_barang'=> $item['kd_barang']
                    ],
                    [
                        'harga_jual'=> $barang->harga_jual,
                        'jumlah'    => $item['jumlah']
                    ]
                );
            }
        }

        return new ApiResource($jual, true, 'Data Berhasil Diperbarui');
    }
}
