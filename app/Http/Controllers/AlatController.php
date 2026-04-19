<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = \App\Models\Alat::all();
        return view('alat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
         'kode_alat' => 'required|unique:alat',
         'nama_alat' => 'required',
         'stok' => 'required|integer',
         'kondisi' => 'required'
     ]);
    
     Alat::create($request->all());
    
     return redirect()->route('alat.index')
         ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alat $alat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
        'kode_alat' => 'required|unique:alat,kode_alat,' . $alat->id,
        'nama_alat' => 'required',
        'stok' => 'required|integer',
        'kondisi' => 'required'
    ]);

    $alat->update($request->all());

    return redirect()->route('alat.index')
        ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()->route('alat.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
