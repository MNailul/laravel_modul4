@extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')
      <h1 class="h2 mb-4">Halaman Dashboard Praktikum</h1>
    @auth
        
        <p class="mb-3 fs-5">Selamat datang, 
            <strong>{{ Auth::user()->name }}</strong> 
        
            @php
                $displayStar = false;
                
                // Cari data Mahasiswa yang namanya cocok dengan user login
                $mahasiswaUser = collect($mahasiswas)->firstWhere('nama', Auth::user()->name);

                // Poin 5.c.b: Pengecekan IPK > 3.50
                if ($mahasiswaUser && $mahasiswaUser['ipk'] > 3.50) { 
                    $displayStar = true;
                }
            @endphp

            @if ($displayStar)
                <span class="ms-1" style="color: gold;" title="Mahasiswa Berprestasi">⭐</span>
            @endif
        </p>

        <h3 class="h4 mb-4 mt-4">Tabel Data Mahasiswa (Controller Data)</h3>
        
        {{-- Tampilan Tabel --}}
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">NIM</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Prodi</th>
                        <th scope="col">SKS</th>
                        <th scope="col">IPK</th>
                        <th scope="col">Status Lulus (5.c.c)</th>
                        <th scope="col">Kategori Mahasiswa (5.c.d)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswas as $mhs)
                        <tr>
                            <td>{{ $mhs['nim'] }}</td>
                            <td>{{ $mhs['nama'] }}</td>
                            <td>{{ $mhs['prodi'] }}</td>
                            <td>{{ $mhs['sks'] }}</td>
                            <td><span class="fw-bold text-success">{{ number_format($mhs['ipk'], 2) }}</span></td>
                            
                            {{-- Poin 5.c.c: Status Lulus berdasarkan SKS --}}
                            <td>
                                @if ($mhs['sks'] < 144)
                                    <span class="badge bg-warning text-dark px-2 py-1">Belum Lulus</span>
                                @else
                                    <span class="badge bg-success px-2 py-1">Sudah Lulus</span>
                                @endif
                            </td>
                            
                            {{-- Poin 5.c.d: Kategori Mahasiswa berdasarkan SKS (menggunakan @switch) --}}
                            <td>
                                @php
                                    $sks = $mhs['sks'];
                                    $kategori = '';
                                    $badge_color = '';
                                @endphp
                                
                                @switch (true)
                                    @case($sks < 80)
                                        @php $kategori = 'Mahasiswa Baru'; $badge_color = 'info'; @endphp
                                        @break
                                    @case($sks >= 80 && $sks < 140)
                                        @php $kategori = 'Mahasiswa Madya'; $badge_color = 'primary'; @endphp
                                        @break
                                    @case($sks >= 140)
                                        @php $kategori = 'Mahasiswa Akhir'; $badge_color = 'danger'; @endphp
                                        @break
                                    @default
                                        @php $kategori = 'Tidak Diketahui'; $badge_color = 'secondary'; @endphp
                                @endswitch
                                
                                <span class="badge bg-{{ $badge_color }} px-2 py-1">{{ $kategori }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    
    {{-- Poin 5.b: Pesan jika belum login --}}
    @else
        <div class="alert alert-danger text-center mt-5 p-4 shadow-lg border-2 border-danger rounded-3">
            <h4 class="alert-heading fw-bold">Akses Ditolak!</h4>
            <p>Anda belum login. Data-data dan nama pengguna di dashboard tidak akan ditampilkan.</p>
            <hr>
            <p class="mb-0">Silakan <a href="{{ route('login') }}" class="alert-link fw-bold">Login</a> atau <a href="{{ route('register') }}" class="alert-link fw-bold">Register</a> untuk melihat konten praktikum.</p>
        </div>
    @endauth
@endsection