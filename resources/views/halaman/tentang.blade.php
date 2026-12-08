@extends('layouts.app')

@section('title', 'Tentang & Cara Kerja Admin / Moderator | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row align-items-center g-4 g-lg-5 mb-4">
        <div class="col-lg-7">
            <h1 class="mb-3">Merajut Warisan Rasa &amp; Cerita Tradisi Danau Toba</h1>
            <p class="text-muted-toba mb-4">
                <strong>Toba Kuliner</strong> adalah panduan kuliner khas dan forum wisatawan maupun warga lokal lintas {{ $totalKabupaten }} kabupaten lingkar Danau Toba. Sistem bekerja dengan dua peran utama: <strong>Pengguna Komunitas</strong> sebagai penjelajah dan pengirim info terkini, serta <strong>Admin / Moderator</strong> sebagai penjaga keakuratan data dan cerita tradisi.
            </p>

            <div class="row g-3 pt-3 border-top">
                <div class="col-6 col-sm-3">
                    <span class="h3 d-block fw-bold text-maroon mb-0">{{ $totalKabupaten }}</span>
                    <span class="small text-muted-toba">Kabupaten</span>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="h3 d-block fw-bold text-maroon mb-0">{{ $totalToko }}</span>
                    <span class="small text-muted-toba">Kedai Pilihan</span>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="h3 d-block fw-bold text-maroon mb-0">{{ $totalMenu }}</span>
                    <span class="small text-muted-toba">Menu Tercatat</span>
                </div>
                <div class="col-6 col-sm-3">
                    <span class="h3 d-block fw-bold text-maroon mb-0">{{ $totalCerita }}</span>
                    <span class="small text-muted-toba">Cerita Tradisi</span>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="rumah-bolon-card toba-backdrop-panel">
                @include('partials.rumah-bolon-frame')
                @include('partials.gorga-corner')
                <div class="p-4">
                    <h2 class="h5 mb-3">3 Lapisan Kolaborasi Cerita &amp; Informasi</h2>
                    <div class="small">
                        <div class="toba-list-row">
                            <h3 class="h6 mb-1 text-maroon">1. Cerita Kuliner Khas Toba (Admin / Moderator)</h3>
                            <p class="text-muted-toba mb-0">Admin / Moderator menjaga sejarah baku serta makna tradisi tiap hidangan, sementara pengguna dapat menambahkan variasi daerah.</p>
                        </div>
                        <div class="toba-list-row">
                            <h3 class="h6 mb-1 text-maroon">2. Data Kedai, Menu &amp; Wiki-Edit Warga</h3>
                            <p class="text-muted-toba mb-0">Penambahan kedai dan menu diverifikasi Admin / Moderator, sedangkan pembaruan jam buka dan harga oleh Kontributor Aktif langsung tayang.</p>
                        </div>
                        <div class="toba-list-row">
                            <h3 class="h6 mb-1 text-maroon">3. Forum Tanya Warga &amp; Jurnal Pengalaman</h3>
                            <p class="text-muted-toba mb-0">Ruang tanya langsung seputar status halal, Jadwal Pasar Pekan (Onan), Info Terkini 1-klik, dan ulasan jujur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.gorga-divider', ['spacingClass' => 'my-4 my-lg-5'])

    <div class="surface-warm toba-backdrop-panel overflow-hidden rounded-4">
        <div class="ulos-seam" aria-hidden="true"></div>
        @include('partials.gorga-corner')
        <div class="p-4 p-lg-5 text-center">
            <h2 class="h4 mb-2">Mulai Menjelajah atau Berbagi Info Sekarang</h2>
            <p class="small text-muted-toba mx-auto mb-4">
                Temukan hidangan yang sesuai selera Anda melalui Filter Selera, tanyakan langsung kepada warga lokal di Forum, atau bantu lengkapi informasi kedai sekitar Danau Toba.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a href="{{ route('pusaka.index') }}" class="btn btn-maroon">Lihat Khas Toba</a>
                <a href="{{ route('komunitas.index') }}" class="btn btn-outline-maroon">Buka Forum</a>
                <a href="{{ route('kontribusi.index') }}" class="btn btn-subtle">Tambah Info</a>
            </div>
        </div>
    </div>
</div>
@endsection
