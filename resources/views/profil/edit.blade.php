@extends('layouts.app')

@section('title', 'Profil & Preferensi Penilai | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 880px;">
    @include('partials.profil-nav')

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="surface-flat p-3 text-center">
                <span class="small text-muted-toba d-block">Pangkat</span>
                <strong class="text-maroon">{{ $user->label_pangkat }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="surface-flat p-3 text-center">
                <span class="small text-muted-toba d-block">Poin Kontribusi</span>
                <strong class="h5 text-maroon mb-0">{{ $user->poin_kontribusi ?? 0 }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="surface-flat p-3 text-center">
                <span class="small text-muted-toba d-block">Daftar Cicip</span>
                <strong class="h5 text-maroon mb-0">{{ $ringkasan['jejak'] }}/{{ $ringkasan['total_pusaka'] }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="surface-flat p-3 text-center">
                <span class="small text-muted-toba d-block">Usulan &amp; Ulasan</span>
                <strong class="h5 text-maroon mb-0">{{ $ringkasan['kontribusi'] + $ringkasan['ulasan'] }}</strong>
            </div>
        </div>
    </div>

    <div class="surface-flat p-4">
        <h1 class="h3 mb-1">Profil &amp; Preferensi Penilai</h1>
        <p class="small text-muted-toba mb-4">Kelola identitas akun dan catatan peran penilaian Anda untuk membantu pembaca memahami perspektif Warga Lokal dan Wisatawan.</p>

        @if($errors->any())
            <div class="alert alert-danger small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="profilNama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="profilNama" name="nama" value="{{ old('nama', $user->nama) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="profilEmail" class="form-label">Alamat Email</label>
                    <input type="email" id="profilEmail" value="{{ $user->email }}" class="form-control" readonly>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="profilTelepon" class="form-label">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="profilTelepon" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="profilTipePenilai" class="form-label">Kategori Penilai Komunitas</label>
                    <select id="profilTipePenilai" name="tipe_penilai" class="form-select">
                        <option value="wisatawan" {{ $user->tipe_penilai === 'wisatawan' ? 'selected' : '' }}>Wisatawan / Pengunjung (Catatan Pelancong)</option>
                        <option value="lokal" {{ $user->tipe_penilai === 'lokal' ? 'selected' : '' }}>Warga Lokal Kawasan Toba (Catatan Warga Setempat)</option>
                    </select>
                    <div class="form-text text-muted-toba">Catatan: Penanda ini menampilkan konteks perspektif ulasan Anda.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-maroon">Simpan Perubahan Profil</button>
        </form>
    </div>
</div>
@endsection
