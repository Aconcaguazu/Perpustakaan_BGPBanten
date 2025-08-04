<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('buku')->get();
        $peminjaman = Peminjaman::with('buku')->where('status', 'Dipinjam')->orderBy('id', 'desc')->get();
        return view('kelolapeminjaman.index', compact('peminjaman'));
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
        $buku = Buku::all();
        return view('kelolapeminjaman.create', compact('buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $peminjaman = new Peminjaman();
        $peminjaman->nama = $request->nama;
        $peminjaman->nip = $request->nip;
        $peminjaman->pokja = $request->pokja;
        $peminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
        $peminjaman->tanggal_pengembalian = Carbon::parse($request->tanggal_peminjaman)->addDays(12);
        $peminjaman->status = 'Dipinjam';
        $peminjaman->save();

        // Menyimpan buku yang dipinjam
        if ($request->has('buku_id')) {
            $peminjaman->buku()->attach($request->buku_id);
        }

        return redirect()->route('datapeminjaman.index')->with('message', 'Data berhasil ditambahkan');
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
        $peminjaman = Peminjaman::find($id);
        $buku = Buku::all(); // Tambahkan data buku untuk pilihan di form edit
        return view('kelolapeminjaman.edit', compact('peminjaman', 'buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->nama = $request->nama;
        $peminjaman->nip = $request->nip;
        $peminjaman->pokja = $request->pokja;
        $peminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
        $peminjaman->tanggal_pengembalian = Carbon::parse($request->tanggal_peminjaman)->addDays(12);
        $peminjaman->status = 'Dipinjam';
        $peminjaman->save();

        return redirect()->route('datapeminjaman.index')->with('message', 'Data berhasil diubah');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();
        return redirect()->route('datapeminjaman.index')->with('message', 'Data berhasil dihapus');
    }

}
