@extends('layouts.app')

@section('title', 'Pilih Peran Komunitas | Toba Kuliner')
@section('auth_shell', 'community')

@section('content')
<section class="auth-stage py-4 py-lg-5">
    <div class="container" style="max-width: 760px;">
        <div class="auth-card-pro">
            <div class="ulos-seam" aria-hidden="true"></div>
            <div class="p-4 p-md-5">
                <div class="auth-step-bar" aria-label="Tahap pendaftaran">
                    <div class="auth-step-item active" aria-current="step">
                        <span class="auth-step-num">1</span>
                        <span>Pilih Peran Penilai</span>
                    </div>
                    <div class="auth-step-item">
                        <span class="auth-step-num">2</span>
                        <span>Lengkapi Data Akun</span>
                    </div>
                </div>

                <h1 class="h2 mb-2">Bergabung ke Komunitas Toba Kuliner</h1>
                <p class="small text-muted-toba mb-4">
                    Setiap anggota memiliki akses penuh untuk menjelajah, bertanya, mencatat Paspor Rasa, serta mengusulkan info kedai. Pilih latar belakang peran Anda sebagai catatan konteks di samping ulasan:
                </p>

                @if($errors->any())
                    <div class="alert alert-danger small mb-3" role="alert">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('register.peran') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="peran" id="peranWisatawan" value="wisatawan" checked>
                            <label class="surface-warm p-3 p-md-4 rounded-3 h-100 d-block border w-100" for="peranWisatawan" style="cursor: pointer;">
                                <span class="badge-halal-ramah mb-2">Catatan Pelancong</span>
                                <span class="d-block h5 mb-1">Wisatawan / Pengunjung</span>
                                <span class="d-block small text-muted-toba">
                                    Untuk pelancong dari luar daerah maupun penikmat kuliner yang mencari panduan jelas status halal, rasa rempah, dan rute kunjungan.
                                </span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="peran" id="peranLokal" value="lokal">
                            <label class="surface-warm p-3 p-md-4 rounded-3 h-100 d-block border w-100" for="peranLokal" style="cursor: pointer;">
                                <span class="badge-otentik mb-2">Catatan Warga Setempat</span>
                                <span class="d-block h5 mb-1">Warga Lokal Kawasan Toba</span>
                                <span class="d-block small text-muted-toba">
                                    Untuk masyarakat asli atau perantau Toba yang memahami takaran andaliman, tradisi lokal, serta kondisi kedai dan hari Onan terbaru.
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="story-callout mb-4" role="note" aria-label="Catatan perbedaan peran">
                        <span class="story-callout-kicker"><span class="toba-diamond" aria-hidden="true"></span>Catatan Peran</span>
                        <p class="small text-muted-toba mb-0">
                            Semua fitur terbuka sama bagi kedua peran. Penanda ini tampil sebagai catatan konteks pada ulasan Anda agar pembaca memahami perbedaan sudut pandang pelancong dan rujukan lidah warga setempat.
                        </p>
                    </div>

                    <button type="submit" class="btn btn-maroon w-100 mb-3">Lanjutkan ke Data Akun</button>
                    <p class="text-center small text-muted-toba mb-0">
                        Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .btn-check:checked + label {
        border: 2px solid var(--toba-primary) !important;
        background-color: var(--toba-primary-soft) !important;
    }
    .btn-check:focus-visible + label {
        outline: 2px solid var(--toba-primary);
        outline-offset: 2px;
    }
</style>
@endpush