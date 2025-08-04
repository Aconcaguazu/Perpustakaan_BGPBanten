<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjaman';
    protected $fillable = ['nama', 'nip', 'pokja', 'tanggal_peminjaman', 'tanggal_pengembalian', 'status'];

    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'buku_peminjaman');
    }


}
