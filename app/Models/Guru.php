<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel 'guru'
    protected $table = 'guru';

    // Mengizinkan semua kolom diisi (karena kita sudah memvalidasinya di Controller nanti)
    protected $guarded = ['id']; 
}
