@extends('layouts.app')

@section('title', 'Dashboard Mitra | ' . $destinasi->nama)

@section('content')
<div class="container py-4">
    @if($destinasi->status_verifikasi === 'ditolak' && $destinasi->catatan_verifikasi)
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
            <div>
                <p class="h6 fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1" aria-hidden="true"></i> Pengajuan Toko Memerlukan Perbaikan:</p>
                <p class="small mb-0">{{ $destinasi->catatan_verifikasi }}</p>
            </div>
            <a href="{{ route('umkm.usaha.edit') }}" class="btn btn-danger btn-sm px-3">Perbaiki Sekarang</a>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                <span class="badge {{ $destinasi->status_verifikasi === 'disetujui' ? 'bg-success' : ($destinasi->status_verifikasi === 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                    STATUS TOKO: {{ strtoupper($destinasi->status_verifikasi) }}
                </span>
                <span class="badge {{ $destinasi->badge_halal_class }}">{{ $destinasi->badge_halal_short }}</span>
                @if($destinasi->is_otentik_batak)
                    <span class="badge-otentik"><i class="bi bi-award-fill text-warning me-1" aria-hidden="true"></i>Otentik Batak Terverifikasi</span>
                @endif
            </div>
            <h1 class="h3 fw-bold mb-0 mt-1">Horas, {{ auth()->user()->nama }}!</h1>
            <p class="text-muted small mb-0"><i class="bi bi-shop text-danger me-1" aria-hidden="true"></i><strong>{{ $destinasi->nama }}</strong> • {{ $destinasi->wilayah->nama_kecamatan ?? '' }}, {{ $destinasi->wilayah->kabupaten ?? '' }}</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('umkm.usaha.edit') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-shop me-1" aria-hidden="true"></i> Profil Toko</a>
            <a href="{{ route('umkm.peta') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i> Peta Lokasi Toko</a>
            <a href="{{ route('umkm.menu.index') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-journal-text me-1" aria-hidden="true"></i> Menu &amp; Cerita ({{ $destinasi->menus->count() }})</a>
            <a href="{{ route('umkm.pratinjau') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-eye me-1" aria-hidden="true"></i> Pratinjau Toko</a>
            <a href="{{ route('umkm.notifikasi') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-bell me-1" aria-hidden="true"></i> Notifikasi</a>
            <a href="{{ route('umkm.akun') }}" class="btn btn-toba-secondary btn-sm px-3"><i class="bi bi-person-gear me-1" aria-hidden="true"></i> Akun</a>
            <a href="{{ route('umkm.label') }}" class="btn btn-toba-primary btn-sm px-3"><i class="bi bi-award me-1" aria-hidden="true"></i> Label Otentik</a>
        </div>
    </div>

    <!-- Kartu Statistik Kunjungan (ERD: statistik_kunjungan) -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-toba card-toba-static p-4">
                <small class="text-muted fw-bold text-uppercase">Kunjungan Profil Usaha</small>
                <p class="display-6 fw-bold mt-1 mb-0" style="color: var(--toba-primary);">{{ number_format($totalDilihat) }}</p>
                <small class="text-success"><i class="bi bi-eye-fill" aria-hidden="true"></i> Total halaman detail dibuka</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-toba card-toba-static p-4">
                <small class="text-muted fw-bold text-uppercase">Klik Petunjuk Rute (Maps)</small>
                <p class="display-6 fw-bold mt-1 mb-0" style="color: var(--toba-primary);">{{ number_format($totalKlikRute) }}</p>
                <small class="text-muted"><i class="bi bi-sign-turn-right-fill text-warning" aria-hidden="true"></i> Calon pengunjung menavigasi lokasi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-toba card-toba-static p-4">
                <small class="text-muted fw-bold text-uppercase">Total Ulasan Masuk</small>
                <p class="display-6 fw-bold mt-1 mb-0" style="color: var(--toba-primary);">{{ number_format($totalUlasan) }}</p>
                <small class="text-muted">Skor Lokal: <strong>{{ $destinasi->rating_lokal > 0 ? number_format($destinasi->rating_lokal, 1) : '-' }}</strong> • Turis: <strong>{{ $destinasi->rating_wisatawan > 0 ? number_format($destinasi->rating_wisatawan, 1) : '-' }}</strong></small>
            </div>
        </div>
    </div>

    <!-- Ulasan Pelanggan Terbaru -->
    <div class="card-toba card-toba-static p-4">
        <h2 class="h5 fw-bold mb-3">Ulasan &amp; Suara Pelanggan Terbaru</h2>
        @forelse($destinasi->ulasans->take(5) as $u)
            <div class="p-3 rounded-3 border mb-2" style="background-color: var(--toba-neutral);">
                <div class="d-flex justify-content-between small mb-1">
                    <strong>{{ $u->user->nama ?? 'Pengunjung' }} ({{ ucfirst($u->tipe_penilai) }})</strong>
                    <span class="text-warning-emphasis fw-bold"><i class="bi bi-star-fill text-warning me-1" aria-hidden="true"></i>{{ $u->rating_umum }}.0 / 5</span>
                </div>
                <p class="small mb-0 text-muted">{{ $u->komentar }}</p>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada ulasan dari pengunjung.</p>
        @endforelse
    </div>
</div>
@endsection