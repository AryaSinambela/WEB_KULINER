@extends('layouts.app')

@section('title', 'Keamanan Kata Sandi | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 820px;">
    @include('partials.profil-nav')

    <div class="surface-flat p-4">
        <h1 class="h3 mb-1">Pengaturan Keamanan Akun</h1>
        <p class="small text-muted-toba mb-4">Perbarui kata sandi akun Anda minimal 8 karakter secara berkala.</p>

        <form action="{{ route('profil.sandi') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="sandiLama" class="form-label">Kata Sandi Saat Ini</label>
                <input type="password" id="sandiLama" name="password_lama" class="form-control" required>
                @error('password_lama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="sandiBaru" class="form-label">Kata Sandi Baru (Min. 8 Karakter)</label>
                    <input type="password" id="sandiBaru" name="password" class="form-control" required minlength="8">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label for="sandiKonfirmasi" class="form-label">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="sandiKonfirmasi" name="password_confirmation" class="form-control" required minlength="8">
                </div>
            </div>
            <button type="submit" class="btn btn-maroon">Perbarui Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
