<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    use HasFactory;

    // Menghubungkan ke tabel 'murid'
    protected $table = 'murid';

    // Mengizinkan semua kolom diisi (karena kita sudah memvalidasinya di Controller nanti)
    protected $guarded = ['id']; 
}