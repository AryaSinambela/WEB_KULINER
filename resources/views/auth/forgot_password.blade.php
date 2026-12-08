@extends('layouts.app')

@section('title', 'Lupa Kata Sandi | Toba Kuliner')
@section('auth_shell', 'community')

@section('content')
<section class="auth-stage py-4 py-lg-5">
    <div class="container" style="max-width: 480px;">
        <div class="auth-card-pro">
            <div class="ulos-seam" aria-hidden="true"></div>
            <div class="p-4 p-md-5">
                <h1 class="h3 mb-1">Atur Ulang Kata Sandi</h1>
                <p class="text-muted-toba small mb-4">Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="forgotEmail" class="form-label">Alamat Email</label>
                        <input type="email" id="forgotEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                        @error('email') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-maroon w-100 mb-3">Kirim Tautan Atur Ulang</button>
                    <div class="pt-3 border-top text-center small">
                        <a href="{{ route('login') }}">Kembali ke Halaman Masuk</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
