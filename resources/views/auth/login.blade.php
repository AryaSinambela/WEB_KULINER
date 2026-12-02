@extends('layouts.app')

@section('title', 'Masuk ke Akun | Toba Kuliner')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card-toba overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 p-4 p-lg-5 d-flex flex-column justify-content-between"
                         style="background-color: var(--toba-primary); color: var(--toba-on-primary);">
                        <div>
                            <h2 class="h3 mb-3" style="color: var(--toba-on-primary);">Masuk ke Komunitas Rasa Danau Toba</h2>
                            <p class="small mb-0" style="color: var(--toba-on-primary); opacity: 0.92;">
                                Jelajahi ensiklopedia hidangan pusaka, tanyakan tips ke warga lokal, tandai Paspor Jejak Rasa, dan bantu lengkapi info kedai tradisional Kaldera Toba.
                            </p>
                        </div>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2 mt-4" style="color: var(--toba-on-primary);">
                            <li><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Ensiklopedia Hidangan Pusaka &amp; Pencocok Rasa</li>
                            <li><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Tanya Warga Lokal &amp; Kabar Lapangan</li>
                            <li><i class="bi bi-check2-circle me-2" aria-hidden="true"></i>Penilaian Terbobot Warga Lokal (1.5x) &amp; Wisatawan</li>
                        </ul>
                    </div>

                    <div class="col-md-7 p-4 p-lg-5">
                        <h1 class="h4 mb-1">Masuk ke Akun Anda</h1>
                        <p class="text-muted-toba small mb-4">Gunakan akun pengguna komunitas Anda untuk melanjutkan.</p>

                        @if($errors->any())
                            <div class="alert alert-danger small py-2" role="alert">{{ $errors->first() }}</div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Alamat Email</label>
                                <input type="email" id="loginEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="loginPassword" class="form-label mb-0">Kata Sandi</label>
                                    <a href="{{ route('password.request') }}" class="small">Lupa kata sandi?</a>
                                </div>
                                <input type="password" id="loginPassword" name="password" class="form-control mt-1" placeholder="Masukkan kata sandi" required>
                            </div>
                            <div class="form-check mb-4 small">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted-toba" for="remember">Ingat saya di perangkat ini</label>
                            </div>
                            <button type="submit" class="btn btn-maroon w-100 mb-3">Masuk</button>
                        </form>

                        <div class="text-center small text-muted-toba">
                            Belum memiliki akun? <a href="{{ route('register') }}" class="fw-bold">Daftar Sekarang</a>
                            <hr>
                            <a href="{{ route('admin.login') }}" class="small">Masuk Konsol Dewan Kurator (Admin)</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection