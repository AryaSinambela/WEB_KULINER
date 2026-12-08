@extends('layouts.app')

@section('title', 'Sunting Usulan Info | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 780px;">
    @include('partials.profil-nav')

    <div class="surface-flat p-4">
        <h1 class="h3 mb-1">Sunting Usulan Sebelum Disetujui Admin / Moderator</h1>
        <p class="small fw-semibold text-maroon mb-3">Jenis Info: {{ $usulan->label_jenis }}</p>

        @if($usulan->catatan_admin)
            <div class="story-callout mb-4">
                <strong>Catatan Revisi Admin / Moderator:</strong> {{ $usulan->catatan_admin }}
            </div>
        @endif

        @php $payload = $usulan->payload ?? []; @endphp

        <form action="{{ route('kontribusi.update', $usulan->id) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12">
                <label for="edit_judul" class="form-label">Judul Usulan</label>
                <input type="text" id="edit_judul" name="judul" class="form-control" value="{{ old('judul', $usulan->judul) }}" required>
            </div>

            @if($usulan->jenis === 'tambah_menu')
                <div class="col-md-6">
                    <label for="edit_harga" class="form-label">Perkiraan Harga Menu (Rp)</label>
                    <input type="number" id="edit_harga" name="harga" class="form-control" value="{{ old('harga', $payload['harga'] ?? 0) }}" min="0">
                </div>
            @elseif(in_array($usulan->jenis, ['tambah_kedai', 'sunting_kedai'], true))
                <div class="col-md-3">
                    <label for="edit_hmin" class="form-label">Harga Min</label>
                    <input type="number" id="edit_hmin" name="harga_min" class="form-control" value="{{ old('harga_min', $payload['harga_min'] ?? '') }}" min="0">
                </div>
                <div class="col-md-3">
                    <label for="edit_hmax" class="form-label">Harga Max</label>
                    <input type="number" id="edit_hmax" name="harga_max" class="form-control" value="{{ old('harga_max', $payload['harga_max'] ?? '') }}" min="0">
                </div>
                <div class="col-md-3">
                    <label for="edit_buka" class="form-label">Jam Buka</label>
                    <input type="time" id="edit_buka" name="jam_buka" class="form-control" value="{{ old('jam_buka', $payload['jam_buka'] ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label for="edit_tutup" class="form-label">Jam Tutup</label>
                    <input type="time" id="edit_tutup" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', $payload['jam_tutup'] ?? '') }}">
                </div>
                <div class="col-12">
                    <label for="edit_alamat" class="form-label">Alamat / Patokan Lokasi</label>
                    <input type="text" id="edit_alamat" name="alamat" class="form-control" value="{{ old('alamat', $payload['alamat'] ?? '') }}">
                </div>
            @endif

            <div class="col-12">
                <label for="edit_ringkasan" class="form-label">Keterangan / Deskripsi / Alasan</label>
                <textarea id="edit_ringkasan" name="ringkasan" rows="4" class="form-control" required>{{ old('ringkasan', $usulan->ringkasan) }}</textarea>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-maroon">Simpan &amp; Ajukan Ulang</button>
                <a href="{{ route('kontribusi.index') }}" class="btn btn-subtle">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
