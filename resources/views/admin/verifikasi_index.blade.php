@extends('layouts.app')

@section('title', 'Meja Kurator & Hidangan Pusaka | Konsol Admin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Meja Dewan Kurator &amp; Manajemen Cerita Induk</h1>
            <p class="small text-muted-toba mb-0">Setujui atau beri catatan revisi pada usulan pengguna, tambah kedai baru secara langsung, dan kelola Cerita Induk Hidangan Pusaka.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('admin.verifikasi.lengkapi-foto') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-subtle btn-sm">
                    Lengkapi Foto Lokal (Wikimedia)
                </button>
            </form>
            <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPusaka">
                + Cerita Induk Pusaka
            </button>
            <button type="button" class="btn btn-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKedaiAdmin">
                + Tambah Kedai Langsung
            </button>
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

    {{-- 1. ANTREAN USULAN KONTRIBUSI PENGGUNA --}}
    <section class="surface-flat p-3 p-md-4 mb-4">
        <h2 class="h5 mb-3">1. Antrean Usulan Kontribusi Pengguna ({{ $antreanUsulan->count() }})</h2>
        <div class="d-flex flex-column gap-3">
            @forelse($antreanUsulan as $u)
                <div class="surface-warm p-3 rounded-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="badge-otentik mb-1">{{ $u->label_jenis }}</span>
                            <h3 class="h6 mb-1">{{ $u->judul }}</h3>
                            <span class="small text-muted-toba">Pengusul: <strong>{{ $u->user->nama ?? 'Pengguna' }}</strong> | Dukungan sesama user: {{ $u->jumlah_dukungan }}</span>
                        </div>
                    </div>
                    <p class="small mb-3">{{ $u->ringkasan }}</p>

                    <form action="{{ route('admin.usulan.setujui', $u->id) }}" method="POST" class="row g-2 align-items-end mb-2">
                        @csrf
                        <div class="col-md-7">
                            <label for="narasi-{{ $u->id }}" class="form-label small">Sunting Narasi / Deskripsi Akhir Kurator (opsional)</label>
                            <input type="text" id="narasi-{{ $u->id }}" name="narasi_kurator" class="form-control"
                                   placeholder="Tulis redaksi akhir cerita/deskripsi agar tampil rapi (kosongkan untuk memakai naskah pengusul)">
                        </div>
                        <div class="col-md-5 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-maroon btn-sm flex-grow-1">Setujui &amp; Tayangkan</button>
                            <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalRevisiUsulan-{{ $u->id }}">
                                Minta Revisi
                            </button>
                        </div>
                    </form>

                    <div class="modal fade" id="modalRevisiUsulan-{{ $u->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form action="{{ route('admin.usulan.revisi', $u->id) }}" method="POST" class="modal-content">
                                @csrf
                                <div class="modal-header">
                                    <h3 class="modal-title h6">Catatan Revisi untuk {{ $u->user->nama ?? 'Pengusul' }}</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="catatanRev-{{ $u->id }}" class="form-label">Catatan Perbaikan</label>
                                    <textarea id="catatanRev-{{ $u->id }}" name="catatan_admin" rows="3" class="form-control" required
                                              placeholder="Jelaskan informasi tambahan atau perbaikan yang diperlukan..."></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-maroon w-100">Kirim Catatan Revisi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="small text-muted-toba mb-0">Tidak ada usulan kontribusi yang menunggu persetujuan saat ini.</p>
            @endforelse
        </div>
    </section>

    {{-- 2. ANTREAN VERIFIKASI KEDAI & PENGAJUAN OTENTIK --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">2. Kedai Menunggu Publikasi ({{ $antreanDestinasi->count() }})</h2>
                <table class="table align-middle small table-mobile-cards mb-0">
                    <thead>
                        <tr>
                            <th>Nama Kedai</th>
                            <th>Kontributor</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antreanDestinasi as $d)
                            <tr>
                                <td data-label="Nama Kedai">
                                    <strong>{{ $d->nama }}</strong>
                                    <span class="d-block text-muted-toba">{{ $d->wilayah->kabupaten ?? '' }}</span>
                                </td>
                                <td data-label="Kontributor">{{ $d->pemilik->nama ?? 'Komunitas' }}</td>
                                <td data-label="Aksi" class="text-end">
                                    <div class="d-flex flex-wrap gap-1 justify-content-end">
                                        <a href="{{ route('admin.verifikasi.show', $d->id) }}" class="btn btn-subtle btn-sm">Tinjau</a>
                                        <form action="{{ route('admin.verifikasi.setujui', $d->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-maroon btn-sm">Setujui</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-toba py-3">Tidak ada antrean kedai baru.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>

        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">3. Antrean Label Otentik Batak ({{ $antreanLabel->count() }})</h2>
                <table class="table align-middle small table-mobile-cards mb-0">
                    <thead>
                        <tr>
                            <th>Kedai</th>
                            <th>Pemohon</th>
                            <th class="text-end">Keputusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antreanLabel as $p)
                            <tr>
                                <td data-label="Kedai"><strong>{{ $p->destinasi->nama ?? '-' }}</strong></td>
                                <td data-label="Pemohon">{{ $p->diajukanOleh->nama ?? '-' }}</td>
                                <td data-label="Keputusan" class="text-end">
                                    <form action="{{ route('admin.verifikasi.label', $p->destinasi_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="aksi" value="disetujui">
                                        <button type="submit" class="btn btn-maroon btn-sm">Terbitkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-toba py-3">Tidak ada pengajuan Label Otentik tertunda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    {{-- 4. ENSIKLOPEDIA CERITA INDUK HIDANGAN PUSAKA --}}
    <section class="surface-flat p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 mb-0">4. Cerita Induk Hidangan Pusaka ({{ $pusakas->count() }})</h2>
                <p class="small text-muted-toba mb-0">Dikelola resmi oleh Dewan Kurator agar sejarah dan filosofi adat tetap akurat.</p>
            </div>
        </div>

        <table class="table align-middle small table-mobile-cards mb-0">
            <thead>
                <tr>
                    <th>Hidangan</th>
                    <th>Karakter &amp; Andaliman</th>
                    <th>Halal</th>
                    <th class="text-end">Kelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pusakas as $p)
                    <tr>
                        <td data-label="Hidangan">
                            <strong>{{ $p->nama }}</strong>
                            <span class="d-block text-muted-toba">{{ $p->subjudul }}</span>
                        </td>
                        <td data-label="Karakter">Level {{ $p->level_andaliman }} | {{ ucfirst(str_replace('_', ' ', $p->karakter_rasa)) }}</td>
                        <td data-label="Halal"><span class="{{ $p->badge_halal_class }}">{{ $p->label_halal }}</span></td>
                        <td data-label="Kelola" class="text-end">
                            <div class="d-flex flex-wrap gap-1 justify-content-end">
                                <button type="button" class="btn btn-outline-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditPusaka-{{ $p->id }}">
                                    Sunting Cerita
                                </button>
                                <form action="{{ route('admin.pusaka.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus entri Hidangan Pusaka ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                </form>
                            </div>

                            <div class="modal fade text-start" id="modalEditPusaka-{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <form action="{{ route('admin.pusaka.update', $p->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h3 class="modal-title h5">Sunting Cerita Induk: {{ $p->nama }}</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-2 mb-2">
                                                <div class="col-md-6">
                                                    <label for="editPusNama-{{ $p->id }}" class="form-label">Nama Hidangan</label>
                                                    <input type="text" id="editPusNama-{{ $p->id }}" name="nama" value="{{ $p->nama }}" class="form-control" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editPusSub-{{ $p->id }}" class="form-label">Subjudul</label>
                                                    <input type="text" id="editPusSub-{{ $p->id }}" name="subjudul" value="{{ $p->subjudul }}" class="form-control" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusKat-{{ $p->id }}" class="form-label">Kategori</label>
                                                    <select id="editPusKat-{{ $p->id }}" name="kategori_id" class="form-select">
                                                        @foreach($kategoris as $k)
                                                            <option value="{{ $k->id }}" {{ $p->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusHalal-{{ $p->id }}" class="form-label">Halal</label>
                                                    <select id="editPusHalal-{{ $p->id }}" name="status_halal" class="form-select">
                                                        <option value="halal" {{ $p->status_halal === 'halal' ? 'selected' : '' }}>100% Halal</option>
                                                        <option value="halal_friendly" {{ $p->status_halal === 'halal_friendly' ? 'selected' : '' }}>Halal-Friendly</option>
                                                        <option value="non_halal" {{ $p->status_halal === 'non_halal' ? 'selected' : '' }}>Non-Halal</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusAndaliman-{{ $p->id }}" class="form-label">Level Andaliman</label>
                                                    <select id="editPusAndaliman-{{ $p->id }}" name="level_andaliman" class="form-select">
                                                        <option value="1" {{ $p->level_andaliman == 1 ? 'selected' : '' }}>1: Lembut</option>
                                                        <option value="2" {{ $p->level_andaliman == 2 ? 'selected' : '' }}>2: Sedang</option>
                                                        <option value="3" {{ $p->level_andaliman == 3 ? 'selected' : '' }}>3: Kuat</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusKar-{{ $p->id }}" class="form-label">Karakter</label>
                                                    <select id="editPusKar-{{ $p->id }}" name="karakter_rasa" class="form-select">
                                                        <option value="kuah_hangat" {{ $p->karakter_rasa === 'kuah_hangat' ? 'selected' : '' }}>Kuah Hangat</option>
                                                        <option value="asam_segar" {{ $p->karakter_rasa === 'asam_segar' ? 'selected' : '' }}>Asam Segar</option>
                                                        <option value="bakar_panggang" {{ $p->karakter_rasa === 'bakar_panggang' ? 'selected' : '' }}>Panggang / Asap</option>
                                                        <option value="kudapan_kopi" {{ $p->karakter_rasa === 'kudapan_kopi' ? 'selected' : '' }}>Kudapan &amp; Kopi</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusWaktu-{{ $p->id }}" class="form-label">Waktu Terbaik</label>
                                                    <select id="editPusWaktu-{{ $p->id }}" name="waktu_terbaik" class="form-select">
                                                        <option value="pagi" {{ $p->waktu_terbaik === 'pagi' ? 'selected' : '' }}>Pagi</option>
                                                        <option value="siang" {{ $p->waktu_terbaik === 'siang' ? 'selected' : '' }}>Siang</option>
                                                        <option value="sore" {{ $p->waktu_terbaik === 'sore' ? 'selected' : '' }}>Sore</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="editPusHarga-{{ $p->id }}" class="form-label">Kisaran Harga</label>
                                                    <input type="number" id="editPusHarga-{{ $p->id }}" name="kisaran_harga" value="{{ $p->kisaran_harga }}" class="form-control" required>
                                                </div>
                                                <div class="col-12">
                                                    <label for="editPusAsal-{{ $p->id }}" class="form-label">Asal-Usul Sajian</label>
                                                    <textarea id="editPusAsal-{{ $p->id }}" name="asal_usul" rows="3" class="form-control" required>{{ $p->asal_usul }}</textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editPusWaktuDetail-{{ $p->id }}" class="form-label">Biasanya Dimasak &amp; Digunakan Kapan</label>
                                                    <textarea id="editPusWaktuDetail-{{ $p->id }}" name="waktu_sajian_detail" rows="3" class="form-control">{{ $p->waktu_sajian_detail }}</textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="editPusRasa-{{ $p->id }}" class="form-label">Bagaimana Rasanya</label>
                                                    <textarea id="editPusRasa-{{ $p->id }}" name="profil_rasa" rows="3" class="form-control">{{ $p->profil_rasa }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label for="editPusMakna-{{ $p->id }}" class="form-label">Makna dalam Adat Batak</label>
                                                    <textarea id="editPusMakna-{{ $p->id }}" name="makna_adat" rows="2" class="form-control" required>{{ $p->makna_adat }}</textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label for="editPusIstilah-{{ $p->id }}" class="form-label">Istilah Lokal</label>
                                                    <input type="text" id="editPusIstilah-{{ $p->id }}" name="istilah_lokal" value="{{ $p->istilah_lokal }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-maroon w-100">Simpan Cerita Induk</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted-toba py-3">Belum ada entri Hidangan Pusaka.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- 5. RIWAYAT KEDAI TERKURASI --}}
    <section class="surface-flat p-3 p-md-4">
        <h2 class="h5 mb-3">5. Kedai Terverifikasi &amp; Kelola Label Otentik ({{ $riwayatDestinasi->count() }})</h2>
        <table class="table align-middle small table-mobile-cards mb-0">
            <thead>
                <tr>
                    <th>Kedai</th>
                    <th>Wilayah</th>
                    <th>Status</th>
                    <th>Label</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatDestinasi as $rd)
                    <tr>
                        <td data-label="Kedai">
                            <a href="{{ route('admin.verifikasi.show', $rd->id) }}" class="fw-bold">{{ $rd->nama }}</a>
                        </td>
                        <td data-label="Wilayah">{{ $rd->wilayah->kabupaten ?? '' }}</td>
                        <td data-label="Status"><span class="badge-halal-murni text-uppercase">{{ $rd->status_verifikasi }}</span></td>
                        <td data-label="Label">{{ $rd->is_otentik_batak ? 'Otentik Batak' : 'Umum' }}</td>
                        <td data-label="Tindakan" class="text-end">
                            <div class="d-flex flex-wrap gap-1 justify-content-end">
                                <a href="{{ route('admin.verifikasi.show', $rd->id) }}" class="btn btn-subtle btn-sm">Detail</a>
                                <form action="{{ route('admin.verifikasi.label', $rd->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="aksi" value="{{ $rd->is_otentik_batak ? 'cabut' : 'disetujui' }}">
                                    <button type="submit" class="btn btn-outline-maroon btn-sm">
                                        {{ $rd->is_otentik_batak ? 'Cabut Otentik' : 'Beri Otentik' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-toba py-3">Belum ada riwayat kedai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

{{-- Modal Tambah Cerita Induk Pusaka --}}
<div class="modal fade" id="modalTambahPusaka" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('admin.pusaka.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5">Terbitkan Cerita Induk Hidangan Pusaka Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label for="addPusNama" class="form-label">Nama Hidangan</label>
                        <input type="text" id="addPusNama" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="addPusSub" class="form-label">Subjudul</label>
                        <input type="text" id="addPusSub" name="subjudul" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusKat" class="form-label">Kategori</label>
                        <select id="addPusKat" name="kategori_id" class="form-select">
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusHalal" class="form-label">Halal</label>
                        <select id="addPusHalal" name="status_halal" class="form-select">
                            <option value="halal">100% Halal</option>
                            <option value="halal_friendly">Halal-Friendly</option>
                            <option value="non_halal">Non-Halal</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusAndaliman" class="form-label">Andaliman</label>
                        <select id="addPusAndaliman" name="level_andaliman" class="form-select">
                            <option value="1">1: Lembut</option>
                            <option value="2">2: Sedang</option>
                            <option value="3">3: Kuat</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusKar" class="form-label">Karakter</label>
                        <select id="addPusKar" name="karakter_rasa" class="form-select">
                            <option value="kuah_hangat">Kuah Hangat</option>
                            <option value="asam_segar">Asam Segar</option>
                            <option value="bakar_panggang">Panggang / Asap</option>
                            <option value="kudapan_kopi">Kudapan &amp; Kopi</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusWaktu" class="form-label">Waktu Terbaik</label>
                        <select id="addPusWaktu" name="waktu_terbaik" class="form-select">
                            <option value="pagi">Pagi</option>
                            <option value="siang">Siang</option>
                            <option value="sore">Sore</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="addPusHarga" class="form-label">Kisaran Harga</label>
                        <input type="number" id="addPusHarga" name="kisaran_harga" value="30000" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="addPusAsal" class="form-label">Asal-Usul Sajian</label>
                        <textarea id="addPusAsal" name="asal_usul" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="addPusWaktuDetail" class="form-label">Biasanya Dimasak &amp; Digunakan Kapan</label>
                        <textarea id="addPusWaktuDetail" name="waktu_sajian_detail" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="addPusRasa" class="form-label">Bagaimana Rasanya</label>
                        <textarea id="addPusRasa" name="profil_rasa" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-12">
                        <label for="addPusMakna" class="form-label">Makna dalam Adat Batak</label>
                        <textarea id="addPusMakna" name="makna_adat" rows="2" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <label for="addPusIstilah" class="form-label">Istilah Lokal (opsional)</label>
                        <input type="text" id="addPusIstilah" name="istilah_lokal" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Terbitkan Hidangan Pusaka</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Kedai Langsung oleh Kurator --}}
<div class="modal fade" id="modalTambahKedaiAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('admin.destinasi.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5">Tambah Kedai Baru Secara Langsung</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-7">
                        <label for="addKedNama" class="form-label">Nama Kedai</label>
                        <input type="text" id="addKedNama" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label for="addKedHalal" class="form-label">Halal</label>
                        <select id="addKedHalal" name="status_halal" class="form-select">
                            <option value="halal">100% Halal</option>
                            <option value="halal_friendly">Halal-Friendly</option>
                            <option value="non_halal">Non-Halal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="addKedWil" class="form-label">Wilayah</label>
                        <select id="addKedWil" name="wilayah_id" class="form-select">
                            @foreach($wilayahs as $w)
                                <option value="{{ $w->id }}">{{ $w->kabupaten }} - {{ $w->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="addKedKat" class="form-label">Kategori</label>
                        <select id="addKedKat" name="kategori_id" class="form-select">
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="addKedAlamat" class="form-label">Alamat</label>
                        <input type="text" id="addKedAlamat" name="alamat" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="addKedLat" class="form-label">Latitude</label>
                        <input type="number" step="0.000001" id="addKedLat" name="latitude" value="2.3338" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="addKedLng" class="form-label">Longitude</label>
                        <input type="number" step="0.000001" id="addKedLng" name="longitude" value="99.0664" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="addKedDesc" class="form-label">Deskripsi</label>
                        <textarea id="addKedDesc" name="deskripsi" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" id="addKedOtentik" name="is_otentik_batak" value="1">
                            <label class="form-check-label small fw-semibold" for="addKedOtentik">Terbitkan sekaligus dengan Label Otentik Batak</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Simpan &amp; Publikasikan Kedai</button>
            </div>
        </form>
    </div>
</div>
@endsection