<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    private function getMahasiswaData()
    {
        // Data Bebas Mahasiswa
        // CATATAN: Pastikan salah satu 'nama' di sini cocok dengan nama user yang Anda gunakan untuk login
        return [
            [
                'nim' => '1202200001',
                'nama' => 'Dewi Lestari',
                'prodi' => 'Informatika',
                'sks' => 155, // Kategori Akhir, Lulus
                'ipk' => 3.90, // IPK > 3.50 (Dapat bintang jika user ini login)
                'status' => 'Aktif',
            ],
            [
                'nim' => '1202200002',
                'nama' => 'Budi Santoso',
                'prodi' => 'Sistem Informasi',
                'sks' => 75, // Kategori Baru, Belum Lulus
                'ipk' => 3.20,
                'status' => 'Aktif',
            ],
            [
                'nim' => '1202200003',
                'nama' => 'Citra Handayani',
                'prodi' => 'Teknik Elektro',
                'sks' => 120, // Kategori Madya, Belum Lulus
                'ipk' => 3.60,
                'status' => 'Aktif',
            ],
            [
                'nim' => '1202200004',
                'nama' => 'Agus Ramadhan',
                'prodi' => 'Teknik Sipil',
                'sks' => 140, // Kategori Madya, Belum Lulus
                'ipk' => 2.89,
                'status' => 'Aktif',
            ],
        ];
    }

    public function index()
    {
        // Mendapatkan data mahasiswa
        $mahasiswas = $this->getMahasiswaData();

        // Mengirim data ke view resources/views/index.blade.php
        return view('index', [
            'mahasiswas' => $mahasiswas,
        ]);
    }
}