<?php

namespace App\Http\Controllers;

use App\Models\Apoteker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApotekerController extends Controller
{
    public function index()
    {
        $apoteker = Apoteker::all();
        return view('pages.dataApoteker.apoteker', compact('apoteker'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_apoteker' => 'required|string|unique:apoteker,kode_apoteker',
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'kota' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        try {
            // Create user dengan role apoteker
            $user = User::create([
                'name' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'apoteker',
            ]);

            // Create apoteker dengan user_id
            Apoteker::create([
                'kode_apoteker' => $validated['kode_apoteker'],
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'kota' => $validated['kota'],
                'user_id' => $user->id,
            ]);

            return redirect()->route('apoteker.index')
                            ->with('success', 'Data apoteker dan akun berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $apoteker = Apoteker::findOrFail($id);
        $user = User::findOrFail($apoteker->user_id);

        $validated = $request->validate([
            'kode_apoteker' => 'required|string|unique:apoteker,kode_apoteker,' . $apoteker->id,
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
            'kota' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        try {

            // Update user
            $user->name = $validated['nama'];
            $user->email = $validated['email'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            // Update apoteker
            $apoteker->update([
                'kode_apoteker' => $validated['kode_apoteker'],
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'kota' => $validated['kota'],
            ]);

            return redirect()->route('apoteker.index')
                ->with('success', 'Data apoteker berhasil diperbarui');

        } catch (\Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }public function destroy($id)
    {
        try {

            $apoteker = Apoteker::findOrFail($id);

            $user = User::find($apoteker->user_id);
            $apoteker->delete();

            if ($user) {
                $user->delete();
            }

            return redirect()->route('apoteker.index')
                ->with('success', 'Data apoteker berhasil dihapus');

        } catch (\Exception $e) {

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }



}
