<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buku = Buku::orderBy('id', 'desc')->get();
        return view('kelolabuku.index', compact('buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelolabuku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $buku = new Buku;
        $buku->judul = $request->judul;
        $buku->kategori = $request->kategori;
        $buku->penulis = $request->penulis;
        $buku->penerbit = $request->penerbit;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->no_induk = $request->no_induk;
        $buku->class = $request->class;
        $buku->copy = $request->copy;
        $buku->keterangan = $request->keterangan;
        $buku->foto = $request->foto;
        if($request->hasFile('foto')){
            $request->file('foto')->move('img/', $request->file('foto')->getClientOriginalName());
            $buku->foto = $request->file('foto')->getClientOriginalName();
        }
        $buku->save();
        return redirect()->route('databuku.index')->with('message', 'Data berhail ditambahkan');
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
        $buku = Buku::find($id);
        return view('kelolabuku.edit', ['buku' => $buku]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);
        $buku->judul = $request->judul;
        $buku->kategori = $request->kategori;
        $buku->penulis = $request->penulis;
        $buku->penerbit = $request->penerbit;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->no_induk = $request->no_induk;
        $buku->class = $request->class;
        $buku->copy = $request->copy;
        $buku->keterangan = $request->keterangan;
        // Periksa apakah ada file gambar yang diunggah
        if ($request->hasFile('foto')) {
            // Validasi file gambar (misalnya, jenis file, ukuran, dll.) jika diperlukan
            // Jika validasi sukses, maka Anda dapat menggantinya
            $request->validate([
                'foto' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Gantilah sesuai kebutuhan
            ]);
    
            // Pindahkan file gambar baru dan simpan nama file yang baru
            $newFileName = $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move('img/', $newFileName);
            $buku->foto = $newFileName;
        }
        $buku->save();
        return redirect()->route('databuku.index')->with('message', 'Data berhail diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('databuku.index')->with('message', 'Data berhail dihapus');
    }
}
