<?php

namespace App\Http\Controllers;

use App\Models\Vhs;
use App\Http\Resources\VhsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VhsController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data vhs
     */
    public function index()
    {
        // ambil semua data vhs
        // $vhss = ....
        $vhss = vhs::all();
        return VhsResource::collection($vhss);
        // return koleksi vhs
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data vhs baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string',
            'year' => 'requires|integer|min:0',

        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                 'success'=>false,
                'message' => 'cek kembali  permintaan',
                // 'errors' => ....
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data vhs
        // $vhs = ....
        $vhs = Vhs::create($validator->validated());
        // return vhs yang dibuat sebagai resource
        // return ....
        return (new VhsResource($vhs))
            ->additonal(['message' => 'vhs berhasil di buat'])
            ->setStatusCode(201)
            ->response();
    }      
            

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data vhs berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....
        $vhs = Vhs::find($id);
        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                 'success'=>false,
                $vhs = Vhs::find($id)
               
               (['message' => 'vhs not found'])
                
                // 'message' => ....
            ], 404);
        }

        // return vhs sebagai resource
        // return ....
        return new VhsResource($vhs);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data vhs yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            
        ]);

        // Cari data vhs berdasarkan ID
        // $vhs = ....
        $vhs = Vhs::find($id);

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                'success'=>false,
                'message'=> 'vhs not found'
                // 'message' => ....


            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                 'success'=>false,
                'message' => 'please check your request',
                // 'errors' => ....
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data vhs
        // $vhs->....
        $vhs->update($validator->validate());
        // return vhs yang diupdate sebagai resource
        // return ....
        return (new VhsResource($vhs))
        ->additional(['message' => 'vhs updated  succesfully'])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data vhs
     */
    public function destroy(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....
        $vhs = Vhs::find($id);

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                'message' => 'vhs not found'
                // 'message' => ....
            ], 404);
        }

        // Hapus data vhs
        // $vhs->....
        $vhs->delete();
        
        return response()->json(['message' => 'vhs deleted succesfully'], 200);

        // return message sukses
        // return ....
    }
}
