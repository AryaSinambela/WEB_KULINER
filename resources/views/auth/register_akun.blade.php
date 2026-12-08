@extends('layouts.app')

@section('title', 'Lengkapi Data Akun | Toba Kuliner')
@section('auth_shell', 'community')

@section('content')
<section class="auth-stage py-4 py-lg-5">
    <div class="container" style="max-width: 660px;">
        <div class="auth-card-pro">
            <div class="ulos-seam" aria-hidden="true"></div>
            <div class="p-4 p-md-5">
                <div class="auth-step-bar justify-content-between" aria-label="Tahap pendaftaran">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="auth-step-item done">
                            <span class="auth-step-num"><i class="bi bi-check2" aria-hidden="true"></i></span>
                            <span>Pilih Peran</span>
                        </div>
                        <div class="auth-step-item active" aria-current="step">
                            <span class="auth-step-num">2</span>
                            <span>Lengkapi Data Akun</span>
                        </div>
                    </div>
                    <a href="{{ route('register') }}" class="small fw-semibold">Ubah Peran</a>
                </div>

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
                            <option value="wisatawan" {{ old('tipe_penilai', $defaultTipe ?? 'wisatawan') === 'wisatawan' ? 'selected' : '' }}>Wisatawan / Pengunjung (Catatan Pelancong)</option>
                            <option value="lokal" {{ old('tipe_penilai', $defaultTipe ?? '') === 'lokal' ? 'selected' : '' }}>Warga Lokal Kawasan Toba (Catatan Warga Setempat)</option>
                        </select>
                        <div class="form-text text-muted-toba">Catatan: Penanda ini membantu pembaca memahami sudut pandang pelancong dan warga setempat pada ulasan kedai.</div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="akunPassword" class="form-label">Kata Sandi (Min. 8 Karakter)</label>
                            <div class="input-group">
                                <input type="password" id="akunPassword" name="password" class="form-control" placeholder="Minimal 8 karakter" required minlength="8">
                                <button type="button"
                                        class="btn btn-subtle btn-icon-tap js-toggle-pw"
                                        data-target="akunPassword"
                                        aria-label="Tampilkan atau sembunyikan kata sandi"
                                        aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="akunPasswordConfirm" class="form-label">Konfirmasi Kata Sandi</label>
                            <div class="input-group">
                                <input type="password" id="akunPasswordConfirm" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required minlength="8">
                                <button type="button"
                                        class="btn btn-subtle btn-icon-tap js-toggle-pw"
                                        data-target="akunPasswordConfirm"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                                        aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-maroon w-100">Buat Akun &amp; Mulai Menjelajah</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection