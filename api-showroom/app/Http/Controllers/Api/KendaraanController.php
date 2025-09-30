<?php

namespace App\Http\Controllers\Api;

use App\Models\Kendaraan;
use App\Http\Controllers\Controller;
use App\Http\Resources\APIResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::latest()->paginate(5);
        return new APIResource(true, 'List Data Kendaraan', $kendaraan);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipe'  => 'required|in:Motor,Mobil,Pickup',
            'jenis' => 'required|string|max:100',
            'nama'  => 'required|string|max:150',
            'harga' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // handle upload opsional
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('kendaraan', 'public'); // hasil: kendaraan/xxxx.jpg
        }

        $kendaraan = Kendaraan::create([
            'tipe'  => $request->tipe,
            'jenis' => $request->jenis,
            'nama'  => $request->nama,
            'harga' => $request->harga,
            'image' => $imagePath, // simpan path atau null
        ]);

        return new APIResource(true, 'Data Kendaraan Berhasil Ditambahkan!', $kendaraan);
    }

    public function show($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json([
                'success' => false,
                'message' => 'Data Kendaraan Tidak Ditemukan!',
                'data'    => null,
            ], 404);
        }

        return new APIResource(true, 'Detail Data Kendaraan!', $kendaraan);
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipe'  => 'required|in:Motor,Mobil,Pickup',
            'jenis' => 'required|string|max:100',
            'nama'  => 'required|string|max:150',
            'harga' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = [
            'tipe'  => $request->tipe,
            'jenis' => $request->jenis,
            'nama'  => $request->nama,
            'harga' => $request->harga,
        ];

        // jika ada file baru, hapus lama & simpan baru
      if ($request->hasFile('image')) {
          if ($kendaraan->image) {
              Storage::disk('public')->delete($kendaraan->image); // hapus path relatif
          }
          $data['image'] = $request->file('image')->store('kendaraan', 'public'); // kendaraan/xxxx.jpg
      }

        $kendaraan->update($data);

        return new APIResource(true, 'Data Kendaraan Berhasil Diubah!', $kendaraan);
    }

    public function destroy($id)
    {
        $kendaraan = Kendaraan::find($id);
        if (!$kendaraan) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        if ($kendaraan->image) {
            Storage::disk('public')->delete($kendaraan->image);
        }

        $kendaraan->delete();

        return new APIResource(true, 'Data Kendaraan Berhasil Dihapus!', null);
    }
}
