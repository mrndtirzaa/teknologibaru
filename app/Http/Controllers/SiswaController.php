<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Halaman index, menampilkan daftar siswa
    public function index()
    {
        $halaman = 'siswa';
        $siswa = [
            'Rasmus Lerdorf',
            'Taylor Otwell',
            'Brendan Eich',
            'John Resig'
        ];

        return view('siswa.index', compact('halaman', 'siswa'));
    }

    // Halaman create, menampilkan form tambah siswa
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa baru dari form
    public function store(Request $request)
    {
        // sementara, kita tampilkan data yang dikirim
        // nanti bisa disambung ke database
        return $request->all();
    }
}
