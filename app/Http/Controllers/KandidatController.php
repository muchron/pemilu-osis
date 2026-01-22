<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use Illuminate\Http\Request;
use Storage;

class KandidatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.kandidat.index', [
            'kandidat' => Kandidat::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.kandidat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpeg,png,jpg',

        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kandidat', 'public');
        }

        Kandidat::create($data);

        return redirect()->route('kandidat.index')->with('success', 'Kandidat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kandidat $kandidat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kandidat $kandidat)
    {
        return view('pages.kandidat.edit', [
            'kandidat' => $kandidat
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kandidat $kandidat)
    {

        // 1. Validasi Data
        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // nullable karena foto tidak wajib ganti
        ]);

        // 2. Ambil semua input kecuali foto
        $data = $request->all();

        // 3. Logika Update Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage agar tidak jadi sampah
            if ($kandidat->foto) {
                Storage::disk('public')->delete($kandidat->foto);
            }

            // Upload foto baru
            $data['foto'] = $request->file('foto')->store('kandidat', 'public');
        } else {
            // Jika tidak upload foto baru, tetap gunakan foto yang lama
            $data['foto'] = $kandidat->foto;
        }

        // 4. Eksekusi Update ke Database
        $kandidat->update($data);

        // 5. Redirect dengan pesan sukses
        return redirect()->route('kandidat.index')->with('success', 'Data kandidat berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kandidat $kandidat)
    {
        // 1. Cek apakah kandidat memiliki foto
        if ($kandidat->foto) {
            // 2. Hapus file foto dari folder storage/app/public/kandidat
            // Kita menggunakan disk 'public'
            Storage::disk('public')->delete($kandidat->foto);
        }

        // 3. Hapus data kandidat dari database
        $kandidat->delete();

        // 4. Redirect dengan pesan sukses
        return redirect()->route('kandidat.index')->with('success', 'Kandidat dan fotonya berhasil dihapus.');
    }
}
