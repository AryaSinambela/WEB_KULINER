@extends('layouts.app')

@section('title', 'Lupa Kata Sandi | Toba Kuliner')

@section('content')
<div class="container py-5" style="max-width: 480px;">
    <div class="surface-flat p-4 p-md-5">
        <h1 class="h4 mb-1">Atur Ulang Kata Sandi</h1>
        <p class="text-muted-toba small mb-4">Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi.</p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="forgotEmail" class="form-label">Alamat Email</label>
                <input type="email" id="forgotEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-maroon w-100 mb-3">Kirim Tautan Atur Ulang</button>
            <div class="text-center small">
                <a href="{{ route('login') }}">Kembali ke Halaman Masuk</a>
            </div>
        </form>
    </div>
</div>
@endsection
