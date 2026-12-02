@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru | Toba Kuliner')

@section('content')
<div class="container py-5" style="max-width: 480px;">
    <div class="surface-flat p-4 p-md-5">
        <h1 class="h4 mb-1">Buat Kata Sandi Baru</h1>
        <p class="text-muted-toba small mb-4">Masukkan kata sandi baru minimal 8 karakter untuk akun Anda.</p>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label for="resetEmail" class="form-label">Alamat Email</label>
                <input type="email" id="resetEmail" name="email" value="{{ old('email', $email) }}" class="form-control" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
                <label for="resetPassword" class="form-label">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input type="password" id="resetPassword" name="password" class="form-control" required minlength="8">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-4">
                <label for="resetPasswordConfirm" class="form-label">Konfirmasi Kata Sandi Baru</label>
                <input type="password" id="resetPasswordConfirm" name="password_confirmation" class="form-control" required minlength="8">
            </div>
            <button type="submit" class="btn btn-maroon w-100">Simpan Kata Sandi Baru</button>
        </form>
    </div>
</div>
@endsection
