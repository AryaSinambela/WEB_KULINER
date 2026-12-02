@extends('layouts.app')

@section('title', 'Detail Kurasi Kedai: ' . $destinasi->nama . ' | Dewan Kurator')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <a href="{{ route('admin.verifikasi.index') }}" class="small fw-semibold text-decoration-none">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Meja Kurator
            </a>
            <h1 class="h3 mt-1 mb-0">Detail Kurasi: {{ $destinasi->nama }}</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('destinasi.show', $destinasi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-subtle btn-sm">Lihat Halaman Publik</a>
            @if($destinasi->status_verifikasi !== 'disetujui')
                <form action="{{ route('admin.verifikasi.setujui', $destinasi->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-maroon btn-sm">Setujui &amp; Publikasikan</button>
                </form>
            @endif
            <form action="{{ route('admin.verifikasi.label', $destinasi->id) }}" method="POST">
                @csrf
                <input type="hidden" name="aksi" value="{{ $destinasi->is_otentik_batak ? 'cabut' : 'disetujui' }}">
                <button type="submit" class="btn btn-outline-maroon btn-sm">
                    {{ $destinasi->is_otentik_batak ? 'Cabut Label Otentik' : 'Terbitkan Label Otentik' }}
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="surface-flat p-4 mb-4">
                <h2 class="h5 mb-3">Identitas Kedai &amp; Kontributor</h2>
                <div class="row g-3 small">
                    <div class="col-6">
                        <span class="text-muted-toba d-block">Nama Kedai</span>
                        <strong>{{ $destinasi->nama }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted-toba d-block">Kontributor Awal</span>
                        <strong>{{ $destinasi->pemilik->nama ?? 'Komunitas Toba Kuliner' }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted-toba d-block">Wilayah</span>
                        <strong>{{ $destinasi->wilayah->nama_kecamatan ?? '' }}, {{ $destinasi->wilayah->kabupaten ?? '' }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted-toba d-block">Status Kehalalan</span>
                        <span class="{{ $destinasi->badge_halal_class }}">{{ $destinasi->label_halal }}</span>
                    </div>
                    <div class="col-12">
                        <span class="text-muted-toba d-block">Alamat</span>
                        <strong>{{ $destinasi->alamat }}</strong>
                    </div>
                    <div class="col-12">
                        <span class="text-muted-toba d-block">Deskripsi</span>
                        <p class="mb-0">{{ $destinasi->deskripsi }}</p>
                    </div>
                </div>
            </div>

            {{-- Form Tambah Menu + Cerita Budaya Langsung oleh Kurator --}}
            <div class="surface-flat p-4 mb-4">
                <h2 class="h5 mb-3">Tambah Menu &amp; Narasi Budaya Langsung</h2>
                <form action="{{ route('admin.menu.store', $destinasi->id) }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-md-7">
                        <label for="admMenuNama" class="form-label">Nama Menu</label>
                        <input type="text" id="admMenuNama" name="nama_menu" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label for="admMenuHarga" class="form-label">Harga (Rp)</label>
                        <input type="number" id="admMenuHarga" name="harga" class="form-control" min="0" required>
                    </div>
                    <div class="col-12">
                        <label for="admMenuPusaka" class="form-label">Tautkan ke Hidangan Pusaka (opsional)</label>
                        <select id="admMenuPusaka" name="hidangan_pusaka_id" class="form-select">
                            <option value="">Tidak ditautkan</option>
                            @foreach($pusakas as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="admMenuDesc" class="form-label">Deskripsi Sajian</label>
                        <input type="text" id="admMenuDesc" name="deskripsi" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="admMenuAsal" class="form-label">Cerita Asal-Usul (opsional)</label>
                        <textarea id="admMenuAsal" name="asal_usul" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="admMenuAdat" class="form-label">Makna Adat (opsional)</label>
                        <textarea id="admMenuAdat" name="makna_adat" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-maroon btn-sm">Simpan Menu &amp; Narasi Budaya</button>
                    </div>
                </form>
            </div>

            <div class="surface-flat p-4">
                <h2 class="h5 mb-3">Menu &amp; Cerita Terpasang ({{ $destinasi->menus->count() }})</h2>
                @forelse($destinasi->menus as $m)
                    <div class="surface-warm p-3 rounded-3 mb-2 small">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $m->nama_menu }}</strong>
                            <span>Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-muted-toba mb-0">{{ $m->deskripsi }}</p>
                    </div>
                @empty
                    <p class="small text-muted-toba mb-0">Belum ada menu tercatat pada kedai ini.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface-flat p-3 mb-4">
                <h2 class="h6 mb-2">Titik Koordinat Peta</h2>
                <div id="verifikasiMap" style="height: 260px; border-radius: 12px;" class="border"></div>
            </div>

            <div class="surface-flat p-4">
                <h2 class="h5 mb-2">Kirim Catatan Revisi</h2>
                <p class="small text-muted-toba mb-3">Berikan catatan perbaikan kepada kontributor jika koordinat atau deskripsi perlu disempurnakan.</p>
                <form action="{{ route('admin.verifikasi.revisi', $destinasi->id) }}" method="POST">
                    @csrf
                    <label for="verifikasiCatatan" class="form-label">Catatan Perbaikan</label>
                    <textarea id="verifikasiCatatan" name="catatan_verifikasi" rows="3" class="form-control mb-3" required>{{ $destinasi->catatan_verifikasi }}</textarea>
                    <button type="submit" class="btn btn-outline-maroon w-100">Simpan Catatan Revisi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ (float) $destinasi->latitude }};
    const lng = {{ (float) $destinasi->longitude }};
    const vMap = L.map('verifikasiMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(vMap);
    L.marker([lat, lng]).addTo(vMap).bindPopup("<strong>{{ addslashes($destinasi->nama) }}</strong>").openPopup();
});
</script>
@endpush
