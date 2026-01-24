<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Pemilihan;
use Illuminate\Http\Request;

class PemilihanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.pemilihan.index', [
            'title' => 'Pemilihan',
            'kandidat' => Kandidat::all(),
            'pemilihan' => Pemilihan::where('nisn', auth('siswa')->user()->nisn)->first(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kandidat' => 'required|exists:kandidats,id_kandidat',
        ]);

        Pemilihan::create([
            'nisn' => $request->nisn,
            'id_kandidat' => $request->id_kandidat,
        ]);

        return redirect()->back()->with('success', 'Vote berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemilihan $pemilihan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemilihan $pemilihan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemilihan $pemilihan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemilihan $pemilihan)
    {
        //
    }
}
