@extends('layouts.app')

@section('title', (isset($ulasan) ? 'Edit Ulasan' : 'Beri Ulasan') . ' | ' . $destinasi->nama)

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 780px;">
    <div class="surface-flat p-4 p-md-5">
        <h1 class="mb-1">{{ isset($ulasan) ? 'Perbarui Ulasan Kuliner' : 'Formulir Ulasan & Penilaian Rasa' }}</h1>
        <p class="text-muted-toba small mb-4">
            Kedai: <strong>{{ $destinasi->nama }}</strong>
            | Status Penilai: <span class="badge-otentik ms-1">{{ auth()->user()->tipe_penilai === 'lokal' ? 'Warga Lokal (Bobot 1.5x)' : 'Wisatawan (Bobot 1.0x)' }}</span>
        </p>

        @if($errors->any())
            <div class="alert alert-danger small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($ulasan) ? route('ulasan.update', $ulasan->id) : route('ulasan.store', $destinasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($ulasan)) @method('PUT') @endif

            <div class="mb-3">
                <label for="ratingUmum" class="form-label">1. Penilaian Keseluruhan (1-5)</label>
                <select id="ratingUmum" name="rating_umum" class="form-select" required>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ (old('rating_umum', $ulasan->rating_umum ?? 5) == $i) ? 'selected' : '' }}>
                            {{ $i }} / 5
                        </option>
                    @endfor
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="ratingRasa" class="form-label">Keaslian Bumbu &amp; Rasa</label>
                    <select id="ratingRasa" name="rating_rasa" class="form-select">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (old('rating_rasa', $ulasan->rating_rasa ?? 5) == $i) ? 'selected' : '' }}>{{ $i }} / 5</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="ratingHarga" class="form-label">Kewajaran Harga</label>
                    <select id="ratingHarga" name="rating_harga" class="form-select">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (old('rating_harga', $ulasan->rating_harga ?? 5) == $i) ? 'selected' : '' }}>{{ $i }} / 5</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="ratingKeotentikan" class="form-label">Keotentikan Tradisi</label>
                    <select id="ratingKeotentikan" name="rating_keotentikan" class="form-select">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (old('rating_keotentikan', $ulasan->rating_keotentikan ?? 5) == $i) ? 'selected' : '' }}>{{ $i }} / 5</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="ulasanKomentar" class="form-label">2. Cerita Pengalaman &amp; Catatan Rasa</label>
                <textarea id="ulasanKomentar" name="komentar" rows="4" class="form-control" required
                          placeholder="Ceritakan aroma rempah andaliman, kesegaran bahan, pelayanan, dan suasana kedai...">{{ old('komentar', $ulasan->komentar ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="ulasanFotos" class="form-label">3. Foto Hidangan atau Kedai (opsional, maks 2 MB/foto)</label>
                <input type="file" id="ulasanFotos" name="fotos[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="d-flex flex-wrap justify-content-between gap-2">
                <a href="{{ route('destinasi.show', $destinasi->id) }}" class="btn btn-subtle">Batal</a>
                <button type="submit" class="btn btn-maroon">{{ isset($ulasan) ? 'Simpan Perubahan Ulasan' : 'Terbitkan Ulasan' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection