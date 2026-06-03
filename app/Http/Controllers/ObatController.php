<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ObatController extends Controller
{
     public function index()
    {
        $obat = Obat::with('supplier')->latest()->get();
        $supplier = Supplier::all();

        return view('pages.obat.obat', compact('obat', 'supplier'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_obat' => 'required|unique:obat,kode_obat',
            'nama_obat' => 'required',
            'gambar_obat' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_obat' => 'required',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
            'tanggal_kadaluarsa' => 'required|date',
            'supplier_id' => 'required|exists:supplier,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $gambar = null;

        if ($request->hasFile('gambar_obat')) {
            $gambar = $request->file('gambar_obat')
                ->store('obat', 'public');
        }

        Obat::create([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'gambar_obat' => $gambar,
            'jenis_obat' => $request->jenis_obat,
            'satuan' => $request->satuan,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_obat' => 'required|unique:obat,kode_obat,' . $id,
            'nama_obat' => 'required',
            'gambar_obat' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_obat' => 'required',
            'satuan' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
            'tanggal_kadaluarsa' => 'required|date',
            'supplier_id' => 'required|exists:supplier,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if ($request->hasFile('gambar_obat')) {

            if ($obat->gambar_obat && Storage::disk('public')->exists($obat->gambar_obat)) {
                Storage::disk('public')->delete($obat->gambar_obat);
            }

            $gambar = $request->file('gambar_obat')
                ->store('obat', 'public');

            $obat->gambar_obat = $gambar;
        }

        $obat->update([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'jenis_obat' => $request->jenis_obat,
            'satuan' => $request->satuan,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
            'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);

        if ($obat->gambar_obat && Storage::disk('public')->exists($obat->gambar_obat)) {
            Storage::disk('public')->delete($obat->gambar_obat);
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus');
    }
}
