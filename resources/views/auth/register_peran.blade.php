@extends('layouts.app')

@section('title', 'Pilih Peran Komunitas | Toba Kuliner')

@section('content')
<div class="container py-4 py-md-5" style="max-width: 760px;">
    <div class="surface-flat p-4 p-md-5">
        <p class="small fw-bold text-maroon mb-1">Langkah 1 dari 2</p>
        <h1 class="mb-2">Bergabung ke Komunitas Toba Kuliner</h1>
        <p class="small text-muted-toba mb-4">
            Semua anggota terdaftar memiliki akses yang sama untuk menjelajah, bertanya, mencatat Paspor Rasa, serta mengusulkan menu atau pembaruan info kedai. Pilih latar belakang Anda untuk penandaan bobot ulasan rasa:
        </p>

        @if($errors->any())
            <div class="alert alert-danger small mb-3" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register.peran') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <input type="radio" class="btn-check" name="peran" id="peranWisatawan" value="wisatawan" checked>
                    <label class="surface-warm p-3 p-md-4 rounded-3 h-100 d-block border w-100" for="peranWisatawan" style="cursor: pointer;">
                        <span class="badge-halal-ramah mb-2">Bobot Ulasan 1.0x</span>
                        <span class="d-block h5 mb-1">Wisatawan / Pengunjung</span>
                        <span class="d-block small text-muted-toba">
                            Untuk pelancong dari luar daerah maupun penikmat kuliner yang mencari panduan jelas status halal, rasa rempah, dan rute kunjungan.
                        </span>
                    </label>
                </div>
                <div class="col-md-6">
                    <input type="radio" class="btn-check" name="peran" id="peranLokal" value="lokal">
                    <label class="surface-warm p-3 p-md-4 rounded-3 h-100 d-block border w-100" for="peranLokal" style="cursor: pointer;">
                        <span class="badge-otentik mb-2">Bobot Ulasan 1.5x</span>
                        <span class="d-block h5 mb-1">Warga Lokal Kawasan Toba</span>
                        <span class="d-block small text-muted-toba">
                            Untuk masyarakat asli atau perantau Toba yang memahami takaran andaliman, tradisi lokal, serta kondisi kedai dan hari Onan terbaru.
                        </span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-maroon w-100 mb-3">Lanjutkan ke Data Akun</button>
            <p class="text-center small text-muted-toba mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-check:checked + label {
        border: 2px solid var(--toba-primary) !important;
        background-color: var(--toba-primary-soft) !important;
    }
</style>
@endpush