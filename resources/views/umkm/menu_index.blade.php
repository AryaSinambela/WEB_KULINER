@extends('layouts.app')

@section('title', 'Kelola Menu & Harga | ' . $destinasi->nama)

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <a href="{{ route('umkm.dashboard') }}" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Dashboard</a>
            <h1 class="h3 fw-bold mb-0 mt-1">Kelola Daftar Menu &amp; Harga</h1>
        </div>
        <button type="button" class="btn btn-toba-primary px-4" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Menu Baru
        </button>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 small py-2 mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        @forelse($destinasi->menus as $idx => $menu)
            @php
                $ceritaMenu = $destinasi->ceritaBudaya->first(function($c) use ($menu) {
                    return str_contains(strtolower($c->judul), strtolower($menu->nama_menu));
                }) ?? $destinasi->ceritaBudaya->values()->get($idx);
            @endphp
            <div class="col-md-6">
                <div class="card-toba h-100 overflow-hidden d-flex flex-column">
                    <div class="destinasi-card-img-wrap">
                        <div class="destinasi-placeholder-fallback">
                            <div class="placeholder-icon-circle">
                                <i class="bi bi-cup-hot" aria-hidden="true"></i>
                            </div>
                            <span class="placeholder-title">{{ $menu->nama_menu }}</span>
                            <span class="placeholder-subtitle">Menu Khas Toba</span>
                        </div>
                        @if(!empty($menu->url_foto))
                            <img src="{{ $menu->url_foto }}"
                                 width="560"
                                 height="210"
                                 class="destinasi-card-img"
                                 alt="{{ $menu->nama_menu }}"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.remove();">
                        @endif
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between menu-card-body">
                        <div class="min-w-0">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h2 class="h6 fw-bold mb-0 flex-grow-1 min-w-0 text-break">{{ $menu->nama_menu }}</h2>
                                <span class="badge bg-dark rounded-pill flex-shrink-0 text-nowrap">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-muted small mb-2 text-break">{{ $menu->deskripsi }}</p>

                            @if($ceritaMenu)
                                <div class="p-2 rounded-3 border mb-3 small menu-story-box">
                                    <span class="badge-otentik mb-1" style="font-size: 9.5px;">CERITA BUDAYA MENU</span>
                                    <strong class="d-block text-dark text-break">{{ $ceritaMenu->judul }}</strong>
                                    <span class="text-muted d-block text-break" style="font-size: 11.5px;">{{ $ceritaMenu->asal_usul }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-toba-secondary btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#modalEditMenu{{ $menu->id }}">
                                <i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Edit Menu &amp; Cerita
                            </button>
                            <form action="{{ route('umkm.menu.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Menu" aria-label="Hapus menu {{ $menu->nama_menu }}">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Menu & Cerita Budaya -->
            <div class="modal fade" id="modalEditMenu{{ $menu->id }}" tabindex="-1" aria-labelledby="modalEditMenuLabel{{ $menu->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <form action="{{ route('umkm.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="cerita_id" value="{{ $ceritaMenu->id ?? '' }}">
                        <div class="modal-header">
                            <h2 class="modal-title h5 fw-bold" id="modalEditMenuLabel{{ $menu->id }}">Edit Menu &amp; Cerita Budaya</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="editMenuNama{{ $menu->id }}" class="form-label small fw-bold">Nama Menu Hidangan *</label>
                                    <input type="text" id="editMenuNama{{ $menu->id }}" name="nama_menu" value="{{ $menu->nama_menu }}" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="editMenuHarga{{ $menu->id }}" class="form-label small fw-bold">Harga per Porsi (Rp) *</label>
                                    <input type="number" id="editMenuHarga{{ $menu->id }}" name="harga" value="{{ $menu->harga }}" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="editMenuDesc{{ $menu->id }}" class="form-label small fw-bold">Deskripsi &amp; Bahan Utama</label>
                                <textarea id="editMenuDesc{{ $menu->id }}" name="deskripsi" rows="2" class="form-control">{{ $menu->deskripsi }}</textarea>
                            </div>
                            <hr>
                            <h3 class="h6 fw-bold small text-uppercase" style="color: var(--toba-primary);"><i class="bi bi-book-half me-1" aria-hidden="true"></i> Cerita Budaya untuk Menu Ini</h3>
                            <div class="mb-2">
                                <label for="editMenuAsal{{ $menu->id }}" class="form-label small fw-bold">Asal-Usul &amp; Sejarah Menu</label>
                                <textarea id="editMenuAsal{{ $menu->id }}" name="asal_usul" rows="2" class="form-control">{{ $ceritaMenu->asal_usul ?? '' }}</textarea>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label for="editMenuMakna{{ $menu->id }}" class="form-label small fw-bold">Makna dalam Adat Batak</label>
                                    <input type="text" id="editMenuMakna{{ $menu->id }}" name="makna_adat" value="{{ $ceritaMenu->makna_adat ?? '' }}" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="editMenuIstilah{{ $menu->id }}" class="form-label small fw-bold">Istilah Lokal</label>
                                    <input type="text" id="editMenuIstilah{{ $menu->id }}" name="istilah_lokal" value="{{ $ceritaMenu->istilah_lokal ?? '' }}" class="form-control">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="editMenuFoto{{ $menu->id }}" class="form-label small fw-bold">Ganti Foto Hidangan (Opsional)</label>
                                <input type="file" id="editMenuFoto{{ $menu->id }}" name="path_foto" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-toba-primary w-100">Simpan Perubahan Menu &amp; Cerita</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-toba card-toba-static p-5 text-center text-muted">
                    Belum ada menu yang ditambahkan. Klik tombol <strong>Tambah Menu Baru</strong> di kanan atas.
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Menu & Cerita Budaya -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-labelledby="modalTambahMenuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('umkm.menu.store') }}" method="POST" enctype="multipart/form-data" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold" id="modalTambahMenuLabel">Tambah Menu Kuliner &amp; Cerita Budaya</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="addMenuNama" class="form-label small fw-bold">Nama Menu Hidangan *</label>
                        <input type="text" id="addMenuNama" name="nama_menu" class="form-control" placeholder="Contoh: Arsik Ikan Mas Bumbu Andaliman" required>
                    </div>
                    <div class="col-md-4">
                        <label for="addMenuHarga" class="form-label small fw-bold">Harga per Porsi (Rp) *</label>
                        <input type="number" id="addMenuHarga" name="harga" class="form-control" placeholder="35000" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="addMenuDesc" class="form-label small fw-bold">Deskripsi &amp; Bahan Utama</label>
                    <textarea id="addMenuDesc" name="deskripsi" rows="2" class="form-control" placeholder="Jelaskan bahan rempah dan cara penyajiannya..."></textarea>
                </div>
                <hr>
                <h3 class="h6 fw-bold small text-uppercase" style="color: var(--toba-primary);"><i class="bi bi-book-half me-1" aria-hidden="true"></i> Cerita Budaya untuk Menu Ini</h3>
                <div class="mb-2">
                    <label for="addMenuAsal" class="form-label small fw-bold">Asal-Usul &amp; Sejarah Menu</label>
                    <textarea id="addMenuAsal" name="asal_usul" rows="2" class="form-control" placeholder="Ceritakan sejarah atau keunikan resep menu ini di toko Anda..."></textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label for="addMenuMakna" class="form-label small fw-bold">Makna dalam Adat Batak</label>
                        <input type="text" id="addMenuMakna" name="makna_adat" class="form-control" placeholder="Contoh: Simbol doa keberkahan keluarga">
                    </div>
                    <div class="col-md-6">
                        <label for="addMenuIstilah" class="form-label small fw-bold">Istilah Lokal</label>
                        <input type="text" id="addMenuIstilah" name="istilah_lokal" class="form-control" placeholder="Contoh: Marsik = dimasak hingga meresap kering">
                    </div>
                </div>
                <div class="mb-2">
                    <label for="addMenuFoto" class="form-label small fw-bold">Foto Hidangan (Opsional)</label>
                    <input type="file" id="addMenuFoto" name="path_foto" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-toba-primary w-100">Simpan Menu &amp; Cerita Budaya</button>
            </div>
        </form>
    </div>
</div>
@endsection