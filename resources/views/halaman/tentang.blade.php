@extends('layouts.app')

@section('title', 'Tentang & Metodologi Kurasi Budaya | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row align-items-center g-4 g-lg-5 mb-5">
        <div class="col-lg-7">
            <h1 class="mb-3">Merajut Warisan Rasa &amp; Cerita Budaya Danau Toba</h1>
            <p class="text-muted-toba mb-4">
                <strong>Toba Kuliner</strong> adalah ruang dokumentasi budaya kuliner dan komunitas wisatawan maupun warga lokal lintas {{ $totalKabupaten }} kabupaten lingkar Kaldera Danau Toba. Sistem bekerja dengan dua peran utama: <strong>Pengguna Komunitas</strong> sebagai penjelajah dan kontributor lapangan, serta <strong>Dewan Kurator Admin</strong> sebagai penjaga keakuratan cerita adat.
            </p>

            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="surface-flat p-3 text-center">
                        <span class="h4 d-block fw-bold text-maroon mb-0">{{ $totalKabupaten }}</span>
                        <span class="small text-muted-toba">Kabupaten</span>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="surface-flat p-3 text-center">
                        <span class="h4 d-block fw-bold text-maroon mb-0">{{ $totalToko }}</span>
                        <span class="small text-muted-toba">Kedai Terkurasi</span>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="surface-flat p-3 text-center">
                        <span class="h4 d-block fw-bold text-maroon mb-0">{{ $totalMenu }}</span>
                        <span class="small text-muted-toba">Menu Tercatat</span>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="surface-flat p-3 text-center">
                        <span class="h4 d-block fw-bold text-maroon mb-0">{{ $totalCerita }}</span>
                        <span class="small text-muted-toba">Arsip Cerita</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface-flat p-4">
                <h2 class="h5 mb-3">3 Lapisan Kolaborasi Cerita &amp; Informasi</h2>
                <ul class="list-unstyled d-flex flex-column gap-3 small mb-0">
                    <li>
                        <h3 class="h6 mb-1 text-maroon">1. Cerita Induk Hidangan Pusaka (Kurator Admin)</h3>
                        <span class="text-muted-toba">Dewan Kurator menulis dan menjaga sejarah baku serta makna adat tiap hidangan. Pengguna dapat mengusulkan variasi cerita daerah tambahan.</span>
                    </li>
                    <li>
                        <h3 class="h6 mb-1 text-maroon">2. Data Kedai, Menu &amp; Wiki-Edit Komunitas</h3>
                        <span class="text-muted-toba">Penambahan kedai atau menu baru melalui kurasi Admin, sedangkan pembaruan jam buka dan harga oleh Penjaga Rasa atau 2 validasi warga lokal dapat langsung tayang.</span>
                    </li>
                    <li>
                        <h3 class="h6 mb-1 text-maroon">3. Tanya Warga Lokal &amp; Jurnal Pengalaman</h3>
                        <span class="text-muted-toba">Ruang interaksi langsung untuk bertanya status halal, jadwal Hari Onan, laporan kondisi lapangan 1-klik, dan berbagi pengalaman kuliner.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="surface-warm p-4 p-lg-5 text-center rounded-4">
        <h2 class="h4 mb-2">Mulai Menjelajah atau Berkontribusi Sekarang</h2>
        <p class="small text-muted-toba mx-auto mb-4">
            Temukan hidangan yang sesuai selera Anda melalui Pencocok Rasa, tanyakan langsung kepada warga lokal, atau bantu lengkapi informasi kedai tradisional sekitar Danau Toba.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-2">
            <a href="{{ route('pusaka.index') }}" class="btn btn-maroon">Buka Atlas Hidangan Pusaka</a>
            <a href="{{ route('komunitas.index') }}" class="btn btn-outline-maroon">Masuk Ruang Komunitas</a>
            <a href="{{ route('kontribusi.index') }}" class="btn btn-subtle">Kirim Kontribusi Data</a>
        </div>
    </div>
</div>
@endsection
