<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    /**
     * Tampilkan daftar pelanggan.
     */
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('created_at', 'desc')->get();
        return view('pages.dataPelanggan.pelanggan', compact('pelanggan'));
    }

    /**
     * Simpan data pelanggan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_pelanggan' => 'required|string|unique:pelanggan,kode_pelanggan|max:50',
            'nama'           => 'required|string|max:100',
            'alamat'         => 'required|string|max:255',
            'no_telepon'     => 'required|string|max:20',
            'kota'           => 'required|string|max:100',
        ], [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.unique'   => 'Kode pelanggan sudah digunakan.',
            'nama.required'           => 'Nama wajib diisi.',
            'alamat.required'         => 'Alamat wajib diisi.',
            'no_telepon.required'     => 'No. telepon wajib diisi.',
            'kota.required'           => 'Kota wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Pelanggan::create([
            'kode_pelanggan' => $request->kode_pelanggan,
            'nama'           => $request->nama,
            'alamat'         => $request->alamat,
            'no_telepon'     => $request->no_telepon,
            'kota'           => $request->kota,
            'user_id'        => auth()->id(),
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Update data pelanggan.
     */
    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_pelanggan' => 'required|string|max:50|unique:pelanggan,kode_pelanggan,' . $id,
            'nama'           => 'required|string|max:100',
            'alamat'         => 'required|string|max:255',
            'no_telepon'     => 'required|string|max:20',
            'kota'           => 'required|string|max:100',
        ], [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.unique'   => 'Kode pelanggan sudah digunakan.',
            'nama.required'           => 'Nama wajib diisi.',
            'alamat.required'         => 'Alamat wajib diisi.',
            'no_telepon.required'     => 'No. telepon wajib diisi.',
            'kota.required'           => 'Kota wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pelanggan->update([
            'kode_pelanggan' => $request->kode_pelanggan,
            'nama'           => $request->nama,
            'alamat'         => $request->alamat,
            'no_telepon'     => $request->no_telepon,
            'kota'           => $request->kota,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus data pelanggan.
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
