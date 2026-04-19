<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with(['alat','peminjam'])->get();
    return view('peminjaman.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $gurus = Guru::all();

    return view('peminjaman.create', compact('siswas', 'gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'alat_id' => 'required',
        'peminjam_id' => 'required'
    ]);

    $alat = Alat::findOrFail($request->alat_id);

    if ($alat->stok <= 0) {
        return back()->with('error', 'Stok alat habis');
    }

    Peminjaman::create([
        'alat_id' => $request->alat_id,
        'peminjam_id' => $request->peminjam_id,
        'tanggal_pinjam' => now(),
        'status' => 'dipinjam'
    ]);

    $alat->decrement('stok'); // 🔥 otomatis kurangi stok

    return redirect()->route('peminjaman.index')
        ->with('success', 'Peminjaman berhasil');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        //
    }
}
