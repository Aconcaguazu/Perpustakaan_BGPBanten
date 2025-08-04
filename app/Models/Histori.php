<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Histori extends Model
{
    use HasFactory;
    protected $table = 'histori';
    protected $fillable = ['nama', 'nip', 'pokja', 'tanggal_peminjaman', 'tanggal_pengembalian', 'status'];

    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'histori_peminjaman_buku');
    }

}
