<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    protected $table = 'buku';
    protected $fillable = ['judul', 'kategori', 'penulis', 'penerbit', 'tahun_terbit', 'no_induk', 'class', 'copy', 'keterangan', 'foto'];

    public function peminjaman()
    {
        return $this->belongsToMany(Peminjaman::class, 'buku_peminjaman');
    }

    public function histori()
    {
        return $this->belongsToMany(Histori::class, 'histori_peminjaman_buku');
    }

}
