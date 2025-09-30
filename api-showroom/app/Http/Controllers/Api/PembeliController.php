<?php

namespace App\Http\Controllers\Api;

use App\Models\Pembeli;
use App\Http\Controllers\Controller;
use App\Http\Resources\APIResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PembeliController extends Controller
{
  /**
  * index/get all
  *
  * @return void
  */
  public function index() {
    $pembeli = Pembeli::latest()->paginate(5);

    return new APIResource(true, 'List Data Pembeli', $pembeli);
  }

  /**
   * store/post/create
   *
   * @param  mixed $request
   * @return void
   */
  public function store(Request $request)
  {
      $validator = Validator::make($request->all(), [
        'nama'        =>  'required',
        'telepon'      =>  'required',
        'email'      =>  'required',
        'alamat'        =>  'required',
       
      ]);

      if ($validator->fails()) {
          return response()->json($validator->errors(), 422);
      }

      $pembeli = Pembeli::create([
        'nama'     =>  $request->nama,
        'telepon'   =>  $request->telepon,
        'email'   =>  $request->email,
        'alamat'   =>  $request->alamat,

      ]);

      return new APIResource(true, 'Data Pembeli Berhasil Ditambahkan!', $pembeli);
  }

  /**
   * show/get by id
   *
   * @param  mixed $id
   * @return void
   */
  public function show($id)
  {
    $pembeli = Pembeli::find($id);

    if (!$pembeli) {
        return response()->json([
            'success' => false,
            'message' => 'Data Pembeli Tidak Ditemukan!',
            'data'    => null,
        ], 404);
    }

    return new APIResource(true, 'Detail Data Pembeli!', $pembeli);
  }

  /**
   * update/put
   *
   * @param  mixed $request
   * @param  mixed $id
   * @return void
   */
  public function update(Request $request, $id)
  {
      $validator = Validator::make($request->all(), [
        'nama'        =>  'required',
        'telepon'      =>  'required',
        'email'      =>  'required',
        'alamat'        =>  'required',
      ]);

      if ($validator->fails()) {
          return response()->json($validator->errors(), 422);
      }

      $pembeli = Pembeli::find($id);

      $pembeli->update([
        'nama'     =>  $request->nama,
        'telepon'   =>  $request->telepon,
        'email'   =>  $request->email,
        'alamat'   =>  $request->alamat,
      ]);

      return new APIResource(true, 'Data Pembeli Berhasil Diubah!', $pembeli);
  }

  /**
   * destroy/delete
   *
   * @param  mixed $id
   * @return void
   */
  public function destroy($id)
  {
      $pembeli = Pembeli::find($id);

      $pembeli->delete();

      return new APIResource(true, 'Data Pembeli Berhasil Dihapus!', null);
  }
}