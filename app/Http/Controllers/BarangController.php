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
        $data = BarangIn::leftJoin('barang', 'penerimaan.barang_id', '=', 'barang.id')
            ->leftJoin('staff', 'penerimaan.penerima_id', '=', 'staff.id')
            ->select('penerimaan.*', 'barang.nama as barang_nama', 'staff.nama as penerima_nama')
            ->get();
        return response()->json($data);
    }

    public function getAllOut()
    {
        $data = BarangOut::leftJoin('barang', 'pengiriman.barang_id', '=', 'barang.id')
            ->leftJoin('staff', 'pengiriman.pengirim_id', '=', 'staff.id')
            ->select('pengiriman.*', 'barang.nama as barang_nama', 'staff.nama as pengirim_nama')
            ->get();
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
        $validated = $request->validate([
            'id' => 'required|integer',
            'nama' => 'required|string',
            'qty' => 'required|integer|min:1',
            'supplier' => 'required|string',
            'penerima_id' => 'required|integer|exists:staff,id',
        ]);

        $data = Barang::firstOrNew(
            ['id' => $validated['id']],
        );
        if ($data->exists) {
            $data->qty = $validated['qty'] + $data->qty;
        } else {
            $data->id = $validated['id'];
            $data->nama = $validated['nama'];
            $data->qty = $validated['qty'];
        }
        $data->save();

        $in = new BarangIn;
        $in->barang_id = $data->id;
        $in->supplier = $validated['supplier'];
        $in->penerima_id = $validated['penerima_id'];
        $in->qty = $validated['qty'];
        $in->save();
        return response()->json(["message" => 'Barang masuk'], 201);
    }

    public function out(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:barang,id',
            'qty' => 'required|integer|min:1',
            'tujuan' => 'required|string',
            'pengirim_id' => 'required|integer|exists:staff,id',
        ]);

        $data = Barang::find($validated['id']);
        if (!$data) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        // Cap qty to available inventory
        $actualQty = min($validated['qty'], $data->qty);

        // Update barang inventory
        $data->qty = $data->qty - $actualQty;
        $data->save();

        // Create pengiriman record with actual qty shipped
        $out = new BarangOut;
        $out->barang_id = $data->id;
        $out->tujuan = $validated['tujuan'];
        $out->pengirim_id = $validated['pengirim_id'];
        $out->qty = $actualQty;
        $out->save();

        $message = $actualQty < $validated['qty'] 
            ? "Barang keluar (capped to available: {$actualQty})" 
            : 'Barang keluar';
        return response()->json(["message" => $message], 201);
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
