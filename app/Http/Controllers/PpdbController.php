<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Murid;

class PpdbController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input Keketatan Tinggi
        $validatedData = $request->validate([
            'no_induk'      => 'required|unique:murid,no_induk|max:20',
            'NIK'           => 'required|unique:murid,NIK|size:16',
            'nama'          => 'required|string|max:100',
            'tempat_lahir'  => 'required|string|max:50',
            'tgl_lahir'     => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ayah'     => 'required|string|max:100',
            'nama_ibu'      => 'required|string|max:100',
            'alamat'        => 'required|string',
            'desa'          => 'required|string|max:50',
            'kecamatan'     => 'required|string|max:50',
            'kabupaten'     => 'required|string|max:50',
        ], [
            // Kustomisasi pesan error agar berbahasa Indonesia
            'no_induk.unique' => 'NISN ini sudah terdaftar sebelumnya.',
            'NIK.unique'      => 'NIK ini sudah terdaftar sebelumnya.',
            'NIK.size'        => 'NIK harus tepat 16 digit.',
            'required'        => 'Kolom :attribute wajib diisi.'
        ]);

        // 2. Simpan ke Database
        Murid::create($validatedData);

        // 3. Kembalikan ke halaman PPDB dengan pesan sukses
        return redirect()->back()->with('success', 'Alhamdulillah! Pendaftaran atas nama ' . $request->nama . ' berhasil dikirim. Silakan tunggu informasi selanjutnya.');
    }
}