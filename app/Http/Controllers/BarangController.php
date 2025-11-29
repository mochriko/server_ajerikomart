<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangIn;
use App\Models\BarangOut;

class BarangController extends Controller
{
    public function getAll()
    {
        $data = Barang::all();
        return response()->json($data);
    }

    public function getAllIn()
    {
        $data = BarangIn::all();
        return response()->json($data);
    }

    public function getItem($id)
    {
        $data = Barang::where('id', '=', $id)->get();

        if (!empty($data)) {
            return response()->json($data);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function create(Request $request)
    {
        $data = Barang::firstOrNew(
            ['id' => $request->id],
        );
        if ($data->exists) {
            $data->qty = $request->qty + $data->qty;
        } else {
            $data->id = $request->id;
            $data->nama = $request->nama;
            $data->qty = $request->qty;
        }
        $data->save();

        $in = new BarangIn;
        $in->barang_id = $data->id;
        $in->qty = $request->qty;
        $in->save();
        return response()->json(["message" => 'Barang masuk'], 201);
    }

    public function out(Request $request)
    {
        $data = Barang::firstOrNew(
            ['id' => $request->id],
        );
        if ($data->exists) {
            $data->qty = $data->qty - $request->qty;
            $data->save();
        }

        $out = new BarangOut;
        $out->barang_id = $data->id;
        $out->qty = $request->qty;
        $out->save();
        return response()->json(["message" => 'Barang keluar'], 201);
    }
    
    public function update(Request $request, String $id)
    {
        if (Barang::where('id', '=', $id)->exists()) {
            $data = Barang::where('id', '=', $id)->first();
            $data->nama = is_null($request->nama) ? $data->nama : $request->nama;
            $data->qty = is_null($request->qty) ? $data->qty : $request->qty;
            $data->save();

            return response()->json(["message" => 'Barang diperbaharui'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }

    public function delete($id)
    {
        if (Barang::where('id', '=', $id)->exists()) {
            $data = Barang::where('id', '=', $id)->first();
            $data->delete();
            
            return response()->json(["message" => 'Barang dihapus'], 200);
        } else {
            abort(404, 'Tidak ditemukan');
        }
    }}
