<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class UmumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Lakukan pencarian judul sekaligus mengurutkan berdasarkan id terbaru
        if ($search) {
            $buku = Buku::where('judul', 'LIKE', "%$search%")
                        ->orderBy('id', 'desc')
                        ->get();
        } else {
            // Jika tidak ada pencarian, tetap urutkan berdasarkan id terbaru
            $buku = Buku::orderBy('id', 'desc')->get();
        }
        
        return view('umum', compact('buku'));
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
