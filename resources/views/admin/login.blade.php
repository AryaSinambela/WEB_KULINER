@extends('layouts.app')

@section('title', 'Masuk Konsol Dewan Kurator | Toba Kuliner')
@section('auth_shell', 'curator')

@section('content')
<section class="auth-curator-stage py-4 py-lg-5">
    <div class="container" style="max-width: 480px;">
        <div class="auth-card-pro">
            @include('partials.rumah-bolon-frame')
            <div class="ulos-seam" aria-hidden="true"></div>
            <div class="p-4 p-md-5">
                <p class="small fw-bold text-maroon mb-1">Otoritas Pengelola</p>
                <h1 class="h3 mb-1">Portal Dewan Kurator &amp; Admin</h1>
                <p class="text-muted-toba small mb-4">
                    Akses khusus kurator untuk menyunting Cerita Induk Hidangan Pusaka, menyetujui kontribusi warga, dan menerbitkan Label Otentik Batak.
                </p>

                @if($errors->any())
                    <div class="alert alert-danger small py-2" role="alert">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('admin.login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="adminLoginEmail" class="form-label">Email Kurator / Admin</label>
                        <input type="email" id="adminLoginEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="adminLoginPassword" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" id="adminLoginPassword" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            <button type="button"
                                    class="btn btn-subtle btn-icon-tap js-toggle-pw"
                                    data-target="adminLoginPassword"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-maroon w-100 mb-3">Masuk Konsol Kurator</button>
                </form>

                <div class="pt-3 border-top text-center small">
                    <a href="{{ route('login') }}">Masuk sebagai Pengguna Komunitas</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
