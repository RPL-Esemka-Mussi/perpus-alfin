<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

protected $fillable = ['siswa_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

public function siswa()
{
    return $this->belongsTo(Student::class, 'siswa_id');
}

public function buku()
{
    return $this->belongsTo(Book::class, 'buku_id');
}

}
