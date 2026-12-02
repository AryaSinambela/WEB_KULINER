@extends('layouts.app')

@section('title', 'Master Data Kategori & Wilayah | Konsol Admin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="mb-4">
        <h1 class="h3 mb-1">Master Data: Kategori Sajian &amp; Wilayah Kaldera Toba</h1>
        <p class="small text-muted-toba mb-0">Kelola kategori makanan dan daftar kecamatan pada 7 kabupaten Danau Toba.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger small mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">Kategori Sajian ({{ $kategoris->count() }})</h2>
                <form action="{{ route('admin.kategori.store') }}" method="POST" class="d-flex gap-2 mb-3">
                    @csrf
                    <label for="newKatNama" class="visually-hidden">Nama kategori baru</label>
                    <input type="text" id="newKatNama" name="nama" class="form-control" placeholder="Nama kategori baru" required>
                    <button type="submit" class="btn btn-maroon flex-shrink-0">Tambah</button>
                </form>

                <div class="d-flex flex-column gap-2">
                    @forelse($kategoris as $kat)
                        <div class="surface-warm p-2 px-3 rounded-3 d-flex justify-content-between align-items-center gap-2 small">
                            <span><strong>{{ $kat->nama }}</strong> ({{ $kat->destinasi_count }} kedai)</span>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-subtle btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditKat{{ $kat->id }}">Edit</button>
                                @if($kat->destinasi_count === 0)
                                    <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>

                            <div class="modal fade" id="modalEditKat{{ $kat->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <form action="{{ route('admin.kategori.update', $kat->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h3 class="modal-title h6">Edit Kategori</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="editKatNama{{ $kat->id }}" class="form-label">Nama Kategori</label>
                                            <input type="text" id="editKatNama{{ $kat->id }}" name="nama" value="{{ $kat->nama }}" class="form-control" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-maroon w-100">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada kategori terdaftar.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">Wilayah Kaldera Toba ({{ $wilayahs->count() }})</h2>
                <form action="{{ route('admin.wilayah.store') }}" method="POST" class="row g-2 mb-3">
                    @csrf
                    <div class="col-5">
                        <label for="newWilKecamatan" class="visually-hidden">Nama Kecamatan</label>
                        <input type="text" id="newWilKecamatan" name="nama_kecamatan" class="form-control" placeholder="Kecamatan" required>
                    </div>
                    <div class="col-4">
                        <label for="newWilKabupaten" class="visually-hidden">Nama Kabupaten</label>
                        <input type="text" id="newWilKabupaten" name="kabupaten" class="form-control" placeholder="Kabupaten" required>
                    </div>
                    <div class="col-3">
                        <button type="submit" class="btn btn-maroon w-100">Tambah</button>
                    </div>
                </form>

                <div class="d-flex flex-column gap-2">
                    @forelse($wilayahs as $w)
                        <div class="surface-warm p-2 px-3 rounded-3 d-flex justify-content-between align-items-center gap-2 small">
                            <span><strong>{{ $w->nama_kecamatan }}</strong>, {{ $w->kabupaten }} ({{ $w->destinasi_count }})</span>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-subtle btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditWil{{ $w->id }}">Edit</button>
                                @if($w->destinasi_count === 0)
                                    <form action="{{ route('admin.wilayah.destroy', $w->id) }}" method="POST" onsubmit="return confirm('Hapus wilayah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>

                            <div class="modal fade" id="modalEditWil{{ $w->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <form action="{{ route('admin.wilayah.update', $w->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h3 class="modal-title h6">Edit Wilayah</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label for="editWilKec{{ $w->id }}" class="form-label">Kecamatan</label>
                                                <input type="text" id="editWilKec{{ $w->id }}" name="nama_kecamatan" value="{{ $w->nama_kecamatan }}" class="form-control" required>
                                            </div>
                                            <div>
                                                <label for="editWilKab{{ $w->id }}" class="form-label">Kabupaten</label>
                                                <input type="text" id="editWilKab{{ $w->id }}" name="kabupaten" value="{{ $w->kabupaten }}" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-maroon w-100">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada wilayah terdaftar.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection