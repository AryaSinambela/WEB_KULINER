@extends('layouts.app')

@section('title', 'Masuk ke Akun | Toba Kuliner')
@section('auth_shell', 'community')

@section('content')
@php
    $loginFoto = \App\Models\FotoDestinasi::resolveImageUrl('images/hero/hero-arsik-toba.jpg')
        ?? \App\Models\FotoDestinasi::resolveImageUrl('images/menu/menu-1-mie-gomak-kuah.jpg');
@endphp

<section class="auth-stage py-4 py-lg-5">
    <div class="container">
        <div class="auth-split-card">
            <div class="auth-split-media">
                <div class="auth-gorga-ribbon" aria-hidden="true"></div>
                @if($loginFoto)
                    <img src="{{ $loginFoto }}"
                         alt="Sajian Arsik Ikan Mas tradisional khas Danau Toba"
                         width="540"
                         height="620"
                         fetchpriority="high"
                         class="auth-split-photo">
                @endif
                <div class="auth-split-scrim" aria-hidden="true"></div>

                <div class="auth-split-media-content">
                    <span class="auth-split-pill">Horas &middot; Danau Toba</span>
                    <h2 class="auth-split-title">Sajian hangat dari tepian Danau Toba</h2>
                    <p class="auth-split-sub d-none d-sm-block">
                        Arsik Ikan Mas, Mie Gomak, dan catatan kedai pilihan warga lokal serta pelancong dengan bumbu andaliman autentik.
                    </p>
                </div>
            </div>

            <div class="auth-split-form">
                <h1 class="auth-split-heading mb-1">Masuk ke Toba Kuliner</h1>
                <p class="small text-muted-toba mb-4">
                    Akses Paspor Rasa, ulasan kedai jujur, dan diskusi komunitas Toba Anda.
                </p>

                @if($errors->any())
                    <div class="alert alert-danger small py-2 mb-3" role="alert">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-envelope auth-input-icon" aria-hidden="true"></i>
                            <input type="email"
                                   id="loginEmail"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control auth-input-control"
                                   placeholder="nama@email.com"
                                   autocomplete="email"
                                   required
                                   autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="loginPassword" class="form-label mb-0">Kata sandi</label>
                            <a href="{{ route('password.request') }}" class="auth-forgot-link">Lupa kata sandi?</a>
                        </div>
                        <div class="auth-input-wrap">
                            <i class="bi bi-lock auth-input-icon" aria-hidden="true"></i>
                            <input type="password"
                                   id="loginPassword"
                                   name="password"
                                   class="form-control auth-input-control"
                                   placeholder="Masukkan kata sandi"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="auth-eye-btn js-toggle-pw"
                                    data-target="loginPassword"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-auth-submit w-100">
                        <span>Masuk Sekarang</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <div class="auth-split-foot">
                    <span>
                        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold ms-1">Daftar Sekarang</a>
                    </span>
                    <a href="{{ route('admin.login') }}" class="text-muted-toba">Portal Kurator</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection