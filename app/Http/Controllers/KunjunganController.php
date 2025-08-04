<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kunjungan = Kunjungan::orderBy('id', 'desc')->get();
        return view('kunjungan.index', compact('kunjungan'));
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
        $kunjungan = new Kunjungan;
        $kunjungan->nama = $request->nama;
        $kunjungan->nip = $request->nip;
        $kunjungan->subbag = $request->subbag;
        $kunjungan->tanggal = $request->tanggal;
        $kunjungan->tujuan = $request->tujuan;
        $kunjungan->save();
        return redirect()->back()->with('success', 'Kunjungan Anda Telah Masuk!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->delete();
        return redirect()->route('kunjungan.index')->with('message', 'Data berhail dihapus');
    }
}
