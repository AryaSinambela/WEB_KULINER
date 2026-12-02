@extends('layouts.app')

@section('title', 'Lengkapi Data Akun | Toba Kuliner')

@section('content')
<div class="container py-4 py-md-5" style="max-width: 640px;">
    <div class="surface-flat p-4 p-md-5">
        <p class="small fw-bold text-maroon mb-1">Langkah 2 dari 2</p>
        <h1 class="h3 mb-1">Pendaftaran Akun Pengguna Toba Kuliner</h1>
        <p class="text-muted-toba small mb-4">Lengkapi informasi akun Anda di bawah ini untuk mulai berkontribusi.</p>

        @if($errors->any())
            <div class="alert alert-danger small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="akunNama" class="form-label">Nama Lengkap</label>
                <input type="text" id="akunNama" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
            </div>
            <div class="mb-3">
                <label for="akunEmail" class="form-label">Alamat Email</label>
                <input type="email" id="akunEmail" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="mb-3">
                <label for="akunTelepon" class="form-label">Nomor Telepon / WhatsApp (opsional)</label>
                <input type="text" id="akunTelepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            <div class="mb-3">
                <label for="akunTipe" class="form-label">Kategori Penilai Komunitas</label>
                <select id="akunTipe" name="tipe_penilai" class="form-select" required>
                    <option value="wisatawan" {{ old('tipe_penilai', $defaultTipe ?? 'wisatawan') === 'wisatawan' ? 'selected' : '' }}>Wisatawan / Pengunjung (Bobot 1.0x)</option>
                    <option value="lokal" {{ old('tipe_penilai', $defaultTipe ?? '') === 'lokal' ? 'selected' : '' }}>Warga Lokal Kawasan Toba (Bobot Adat 1.5x)</option>
                </select>
            </div>
            <div class="row g-2 mb-4">
                <div class="col-sm-6">
                    <label for="akunPassword" class="form-label">Kata Sandi (Min. 8 Karakter)</label>
                    <input type="password" id="akunPassword" name="password" class="form-control" placeholder="Minimal 8 karakter" required minlength="8">
                </div>
                <div class="col-sm-6">
                    <label for="akunPasswordConfirm" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" id="akunPasswordConfirm" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required minlength="8">
                </div>
            </div>

            <button type="submit" class="btn btn-maroon w-100">Buat Akun &amp; Mulai Menjelajah</button>
        </form>
    </div>
</div>
@endsection