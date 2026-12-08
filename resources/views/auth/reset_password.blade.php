@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru | Toba Kuliner')
@section('auth_shell', 'community')

@section('content')
<section class="auth-stage py-4 py-lg-5">
    <div class="container" style="max-width: 480px;">
        <div class="auth-card-pro">
            <div class="ulos-seam" aria-hidden="true"></div>
            <div class="p-4 p-md-5">
                <h1 class="h3 mb-1">Buat Kata Sandi Baru</h1>
                <p class="text-muted-toba small mb-4">Masukkan kata sandi baru minimal 8 karakter untuk akun Anda.</p>

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label for="resetEmail" class="form-label">Alamat Email</label>
                        <input type="email" id="resetEmail" name="email" value="{{ old('email', $email) }}" class="form-control" required>
                        @error('email') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="resetPassword" class="form-label">Kata Sandi Baru (Min. 8 Karakter)</label>
                        <div class="input-group">
                            <input type="password" id="resetPassword" name="password" class="form-control" placeholder="Minimal 8 karakter" required minlength="8">
                            <button type="button"
                                    class="btn btn-subtle btn-icon-tap js-toggle-pw"
                                    data-target="resetPassword"
                                    aria-label="Tampilkan atau sembunyikan kata sandi baru"
                                    aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="resetPasswordConfirm" class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" id="resetPasswordConfirm" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" required minlength="8">
                            <button type="button"
                                    class="btn btn-subtle btn-icon-tap js-toggle-pw"
                                    data-target="resetPasswordConfirm"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                    aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-maroon w-100">Simpan Kata Sandi Baru</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
