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

    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-4" role="alert">
            <strong>Periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                        <label for="admMenuPusaka" class="form-label">Tautkan ke Khas Toba (opsional)</label>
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
                        <label for="admMenuAsal" class="form-label">Asal-Usul Makanan (opsional)</label>
                        <textarea id="admMenuAsal" name="asal_usul" rows="2" class="form-control" placeholder="Cerita lahirnya sajian ini..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="admMenuWaktu" class="form-label">Biasanya Dimasak &amp; Digunakan Kapan (opsional)</label>
                        <textarea id="admMenuWaktu" name="waktu_sajian" rows="2" class="form-control" placeholder="Mis. sarapan pasar Onan atau acara pesta adat..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="admMenuRasa" class="form-label">Bagaimana Rasanya (opsional)</label>
                        <textarea id="admMenuRasa" name="profil_rasa" rows="2" class="form-control" placeholder="Cita rasa, tekstur, aroma rempah..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="admMenuAdat" class="form-label">Makna &amp; Tata Adat (opsional)</label>
                        <textarea id="admMenuAdat" name="makna_adat" rows="2" class="form-control" placeholder="Makna budaya bila digunakan dalam adat Batak..."></textarea>
                    </div>
                    <div class="col-12">
                        <label for="admMenuIstilah" class="form-label">Istilah Lokal (opsional)</label>
                        <input type="text" id="admMenuIstilah" name="istilah_lokal" class="form-control" placeholder="Mis. Gomak, Dekke Sitiotio, Unte Jungga">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-maroon btn-sm">Simpan Menu &amp; Cerita Budaya</button>
                    </div>
                </form>
            </div>

            <div class="surface-flat p-4 mb-4">
                <h2 class="h5 mb-3">Menu Terpasang ({{ $destinasi->menus->count() }})</h2>
                @forelse($destinasi->menus as $m)
                    <div class="surface-warm p-3 rounded-3 mb-2 small">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $m->nama_menu }}</strong>
                            <span>Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-muted-toba mb-1">{{ $m->deskripsi }}</p>
                        @if($m->ceritaBudaya)
                            <span class="badge-otentik">Memiliki cerita khusus: {{ \Illuminate\Support\Str::limit($m->ceritaBudaya->judul, 48) }}</span>
                        @endif
                    </div>
                @empty
                    <p class="small text-muted-toba mb-0">Belum ada menu tercatat pada kedai ini.</p>
                @endforelse
            </div>

            {{-- Kelola & Sunting Cerita Budaya Kedai --}}
            <div class="surface-flat p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-0">Kelola Cerita Makanan &amp; Adat ({{ $destinasi->ceritaBudaya->count() }})</h2>
                        <p class="small text-muted-toba mb-0">Tambahkan atau perbarui cerita asal-usul, waktu masak, rasa, dan makna adat untuk menu di kedai ini.</p>
                    </div>
                    <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahCeritaKedai">
                        + Tambah Cerita Makanan
                    </button>
                </div>

                @forelse($destinasi->ceritaBudaya as $cerita)
                    <div class="surface-warm p-3 rounded-3 mb-3 small">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <strong class="d-block">{{ $cerita->judul }}</strong>
                                @if($cerita->menuDestinasi)
                                    <span class="text-muted-toba">Menu terkait: {{ $cerita->menuDestinasi->nama_menu }}</span>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditCerita-{{ $cerita->id }}">
                                    Sunting
                                </button>
                                <form action="{{ route('admin.cerita-budaya.destroy', $cerita->id) }}" method="POST" onsubmit="return confirm('Hapus catatan cerita budaya ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <p class="mb-1"><strong>Asal-Usul:</strong> {{ \Illuminate\Support\Str::limit($cerita->asal_usul, 140) }}</p>
                        @if($cerita->waktu_sajian)
                            <p class="mb-1"><strong>Waktu Saji:</strong> {{ \Illuminate\Support\Str::limit($cerita->waktu_sajian, 120) }}</p>
                        @endif
                        @if($cerita->profil_rasa)
                            <p class="mb-1"><strong>Cita Rasa:</strong> {{ \Illuminate\Support\Str::limit($cerita->profil_rasa, 120) }}</p>
                        @endif
                        <p class="mb-0"><strong>Makna Adat:</strong> {{ \Illuminate\Support\Str::limit($cerita->makna_adat, 140) }}</p>
                    </div>

                    <div class="modal fade" id="modalEditCerita-{{ $cerita->id }}" tabindex="-1" aria-labelledby="modalEditCeritaLabel-{{ $cerita->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <form action="{{ route('admin.cerita-budaya.update', $cerita->id) }}" method="POST" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h3 class="modal-title h5" id="modalEditCeritaLabel-{{ $cerita->id }}">Sunting Cerita Makanan</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-5">
                                        <label for="editCeritaMenu-{{ $cerita->id }}" class="form-label">Tautkan ke Menu (opsional)</label>
                                        <select id="editCeritaMenu-{{ $cerita->id }}" name="menu_destinasi_id" class="form-select">
                                            <option value="">Cerita umum kedai</option>
                                            @foreach($destinasi->menus as $m)
                                                <option value="{{ $m->id }}" {{ (int) $cerita->menu_destinasi_id === (int) $m->id ? 'selected' : '' }}>
                                                    {{ $m->nama_menu }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label for="editCeritaJudul-{{ $cerita->id }}" class="form-label">Judul Cerita</label>
                                        <input type="text" id="editCeritaJudul-{{ $cerita->id }}" name="judul" class="form-control" value="{{ $cerita->judul }}" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="editCeritaAsal-{{ $cerita->id }}" class="form-label">Asal-Usul Makanan</label>
                                        <textarea id="editCeritaAsal-{{ $cerita->id }}" name="asal_usul" rows="3" class="form-control" required>{{ $cerita->asal_usul }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="editCeritaWaktu-{{ $cerita->id }}" class="form-label">Biasanya Dimasak &amp; Digunakan Kapan</label>
                                        <textarea id="editCeritaWaktu-{{ $cerita->id }}" name="waktu_sajian" rows="3" class="form-control">{{ $cerita->waktu_sajian }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="editCeritaRasa-{{ $cerita->id }}" class="form-label">Bagaimana Rasanya</label>
                                        <textarea id="editCeritaRasa-{{ $cerita->id }}" name="profil_rasa" rows="3" class="form-control">{{ $cerita->profil_rasa }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="editCeritaAdat-{{ $cerita->id }}" class="form-label">Tata Adat &amp; Filosofi Jika Digunakan</label>
                                        <textarea id="editCeritaAdat-{{ $cerita->id }}" name="makna_adat" rows="3" class="form-control" required>{{ $cerita->makna_adat }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="editCeritaIstilah-{{ $cerita->id }}" class="form-label">Istilah Lokal (opsional)</label>
                                        <input type="text" id="editCeritaIstilah-{{ $cerita->id }}" name="istilah_lokal" class="form-control" value="{{ $cerita->istilah_lokal }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-maroon w-100">Simpan Perubahan Cerita</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="small text-muted-toba mb-0">Belum ada catatan cerita budaya pada kedai ini. Klik tombol "+ Tambah Cerita Makanan" untuk menambahkannya.</p>
                @endforelse
            </div>

            <div class="modal fade" id="modalTambahCeritaKedai" tabindex="-1" aria-labelledby="modalTambahCeritaKedaiLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <form action="{{ route('admin.cerita-budaya.store', $destinasi->id) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h3 class="modal-title h5" id="modalTambahCeritaKedaiLabel">Tambah Cerita Makanan untuk {{ $destinasi->nama }}</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
                        </div>
                        <div class="modal-body row g-3">
                            <div class="col-md-5">
                                <label for="addCeritaMenu" class="form-label">Tautkan ke Menu (opsional)</label>
                                <select id="addCeritaMenu" name="menu_destinasi_id" class="form-select">
                                    <option value="">Cerita umum kedai</option>
                                    @foreach($destinasi->menus as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_menu }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label for="addCeritaJudul" class="form-label">Judul Cerita</label>
                                <input type="text" id="addCeritaJudul" name="judul" class="form-control" required placeholder="Contoh: Manuk Napinadar: Sajian Doa Restu Keluarga">
                            </div>
                            <div class="col-12">
                                <label for="addCeritaAsal" class="form-label">Asal-Usul Makanan</label>
                                <textarea id="addCeritaAsal" name="asal_usul" rows="3" class="form-control" required placeholder="Ceritakan asal mula dan sejarah makanan ini..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="addCeritaWaktu" class="form-label">Biasanya Dimasak &amp; Digunakan Kapan</label>
                                <textarea id="addCeritaWaktu" name="waktu_sajian" rows="3" class="form-control" placeholder="Sarapan harian, hari pekan Onan, acara adat..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="addCeritaRasa" class="form-label">Bagaimana Rasanya</label>
                                <textarea id="addCeritaRasa" name="profil_rasa" rows="3" class="form-control" placeholder="Tekstur, aroma, pedas getir andaliman, gurih santan..."></textarea>
                            </div>
                            <div class="col-12">
                                <label for="addCeritaAdat" class="form-label">Tata Adat &amp; Filosofi Jika Digunakan</label>
                                <textarea id="addCeritaAdat" name="makna_adat" rows="3" class="form-control" required placeholder="Jelaskan aturan penyajian dan maknanya dalam budaya Batak..."></textarea>
                            </div>
                            <div class="col-12">
                                <label for="addCeritaIstilah" class="form-label">Istilah Lokal (opsional)</label>
                                <input type="text" id="addCeritaIstilah" name="istilah_lokal" class="form-control" placeholder="Contoh: Dekke Sitiotio, Parhobas, Jambar">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-maroon w-100">Simpan Cerita Makanan</button>
                        </div>
                    </form>
                </div>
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
