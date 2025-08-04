<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jumlahBuku = Buku::count(); // Menghitung jumlah buku
        $jumlahKunjungan = Kunjungan::count(); // Menghitung jumlah Pengunjung

        $title = "DATA TOTAL PENGUNJUNG PERPUSTAKAAN";
        $kunjunganPerBulan = Kunjungan::select(
            DB::raw("COUNT(*) as total_kunjungan"),
            DB::raw("MONTH(tanggal) as bulan"),
            DB::raw("YEAR(tanggal) as tahun")
        )
        ->groupBy(DB::raw("YEAR(tanggal), MONTH(tanggal)"))
        ->get();

        $labels = [];
        $data = [];

        foreach ($kunjunganPerBulan as $item) {
            $labels[] = $item->bulan . ' ' . $item->tahun;
            $data[] = $item->total_kunjungan;
        }

        return view('officer.master', compact('title', 'labels', 'jumlahBuku', 'jumlahKunjungan'))
            ->with('labels', json_encode($labels))
            ->with('data', json_encode($data));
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
