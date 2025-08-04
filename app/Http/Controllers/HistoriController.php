<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Histori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $histori = Histori::orderBy('id', 'desc')->get();
        $peminjaman = Peminjaman::with('buku')->get();
        return view('kelolapeminjaman.histori', compact('histori', 'peminjaman'));
    }

    public function histori()
    {
        $histori = DB::table('histori')
        ->join('histori_peminjaman_buku', 'histori.id', '=', 'histori_peminjaman_buku.histori_id')
        ->join('buku', 'histori_peminjaman_buku.buku_id', '=', 'buku.id')
        ->select('histori.*', DB::raw('GROUP_CONCAT(buku.judul) as judul'))
        ->groupBy('histori.id')
        ->orderBy('histori.tanggal_pengembalian', 'desc')
        ->get();


        return view('kelolapeminjaman.histori', compact('histori'));
    }



    public function markAsReturned(Request $request, $id)
{
    // Cari peminjaman berdasarkan ID
    $peminjaman = Peminjaman::with('buku')->findOrFail($id);

    // Menyimpan peminjaman ke tabel histori
    $histori = DB::table('histori')->insertGetId([
        'nama' => $peminjaman->nama,
        'nip' => $peminjaman->nip,
        'pokja' => $peminjaman->pokja,
        'tanggal_peminjaman' => $peminjaman->tanggal_peminjaman,
        'tanggal_pengembalian' => now(), // Sesuaikan dengan tanggal pengembalian
        'status' => 'Dikembalikan',
        'created_at' => now(),
    ]);

    // Menghubungkan buku dengan histori peminjaman
    $bukuIds = $peminjaman->buku->pluck('id')->toArray();
    DB::table('histori_peminjaman_buku')->insert(
        array_map(fn($buku_id) => [
            'histori_id' => $histori, 
            'buku_id' => $buku_id
        ], $bukuIds)
    );

    // Ubah status peminjaman menjadi 'Dikembalikan' di tabel peminjaman
    $peminjaman->status = 'Dikembalikan';
    $peminjaman->save();

    // Menghapus peminjaman dari tabel peminjaman, jika perlu
    $peminjaman->delete();

    return redirect()->route('datapeminjaman.index')->with('message', 'Peminjaman berhasil dikembalikan dan dipindahkan ke histori.');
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
        //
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
        //
    }
}
