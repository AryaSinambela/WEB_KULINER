@extends('layouts.app')

@section('title', 'Masuk Portal Mitra UMKM | Toba Kuliner')

@section('content')
<div class="container py-5" style="max-width: 460px;">
    <div class="card-toba card-toba-static p-4 p-md-5">
        <h1 class="h4 fw-bold mb-1">Masuk ke Dashboard Toko</h1>
        <p class="text-muted small mb-4">Kelola profil toko, titik peta GPS, daftar menu, dan cerita budaya kuliner Anda.</p>

        <form action="{{ route('umkm.login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="umkmLoginEmail" class="form-label small fw-bold">Email Mitra *</label>
                <input type="email" id="umkmLoginEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="mitra@email.com" required autofocus>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
                <label for="umkmLoginPassword" class="form-label small fw-bold">Kata Sandi *</label>
                <input type="password" id="umkmLoginPassword" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>
            <button type="submit" class="btn btn-toba-primary w-100 py-2 mb-3">Masuk Dashboard Mitra</button>
            <div class="text-center small">
                Belum mendaftarkan toko? <a href="{{ route('umkm.register') }}" class="fw-bold text-decoration-none" style="color: var(--toba-primary);">Daftar Mitra Baru</a>
            </div>
        </form>
    </div>
</div>
@endsection
