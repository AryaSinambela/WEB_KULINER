@extends('layouts.app')

@section('title', 'Tambah Info & Wiki-Edit | Toba Kuliner')

@section('content')
@php
    $user = auth()->user();
    $poin = (int) ($user->poin_kontribusi ?? 0);
    $butuhPoin = max(0, 3 - $poin);
@endphp

<div class="container py-4 py-lg-5">
    @include('partials.profil-nav')

    <div class="row g-4 align-items-center mb-4">
        <div class="col-lg-8">
            <h1 class="mb-2">Tambah Info &amp; Sunting Data Kuliner</h1>
            <p class="text-muted-toba mb-0">
                Pengguna dapat menambah menu baru, kedai baru, mengajukan Label Khas Asli, atau melengkapi cerita tradisi untuk ditinjau Admin / Moderator. Untuk pembaruan ringan (jam buka &amp; kisaran harga), <strong>Kontributor Aktif</strong> atau usulan dengan 2 validasi warga lokal dapat langsung tayang.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted-toba">Status Kontributor Anda</span>
                    <span class="badge-otentik">{{ $user->label_pangkat }}</span>
                </div>
                <p class="small mb-1"><strong>{{ $poin }} info disetujui</strong></p>
                <p class="small text-muted-toba mb-0">
                    @if($user->isPenjagaRasa())
                        Suntingan info kedai (Wiki-Edit) Anda langsung diterapkan ke halaman kedai disertai riwayat suntingan.
                    @else
                        Kumpulkan {{ $butuhPoin }} info disetujui lagi untuk membuka hak Wiki-Edit langsung (Kontributor Aktif).
                    @endif
                </p>
            </div>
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
            <div class="surface-flat p-3 p-md-4">
                <h2 class="h5 mb-3">1. Pilih Jenis Info</h2>

                <ul class="nav nav-pills gap-2 mb-4" id="tabKontribusi" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba {{ $presetTab === 'tambah_menu' ? 'active' : '' }}"
                                id="tab-menu-btn" data-bs-toggle="pill" data-bs-target="#pane-menu" type="button" role="tab">
                            Tambah Menu Kedai
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba {{ $presetTab === 'tambah_kedai' ? 'active' : '' }}"
                                id="tab-kedai-btn" data-bs-toggle="pill" data-bs-target="#pane-kedai" type="button" role="tab">
                            Usul Kedai Baru
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba {{ $presetTab === 'sunting_kedai' ? 'active' : '' }}"
                                id="tab-sunting-btn" data-bs-toggle="pill" data-bs-target="#pane-sunting" type="button" role="tab">
                            Wiki-Edit Info Kedai
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba {{ $presetTab === 'lengkapi_cerita' ? 'active' : '' }}"
                                id="tab-cerita-btn" data-bs-toggle="pill" data-bs-target="#pane-cerita" type="button" role="tab">
                            Lengkapi Cerita Khas Toba
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="chip-toba {{ $presetTab === 'nominasi_otentik' ? 'active' : '' }}"
                                id="tab-otentik-btn" data-bs-toggle="pill" data-bs-target="#pane-otentik" type="button" role="tab">
                            Ajukan Label Khas Asli
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade {{ $presetTab === 'tambah_menu' ? 'show active' : '' }}" id="pane-menu" role="tabpanel">
                        <form action="{{ route('kontribusi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="jenis" value="tambah_menu">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="menu_destinasi_id" class="form-label">Pilih Kedai / Rumah Makan</label>
                                    <select id="menu_destinasi_id" name="destinasi_id" class="form-select" required>
                                        <option value="">Pilih kedai tujuan</option>
                                        @foreach($destinasis as $d)
                                            <option value="{{ $d->id }}" {{ (string) $presetDestinasiId === (string) $d->id ? 'selected' : '' }}>
                                                {{ $d->nama }} ({{ $d->wilayah->kabupaten ?? 'Toba' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label for="menu_nama" class="form-label">Nama Menu Makanan / Minuman</label>
                                    <input type="text" id="menu_nama" name="nama_menu" value="{{ old('nama_menu') }}" class="form-control" required placeholder="Contoh: Naniura Ikan Mas Khas Samosir">
                                </div>
                                <div class="col-md-5">
                                    <label for="menu_harga" class="form-label">Perkiraan Harga (Rp)</label>
                                    <input type="number" id="menu_harga" name="harga" value="{{ old('harga') }}" class="form-control" min="0" required placeholder="35000">
                                </div>
                                <div class="col-md-6">
                                    <label for="menu_pusaka" class="form-label">Kaitkan ke Khas Toba (opsional)</label>
                                    <select id="menu_pusaka" name="hidangan_pusaka_id" class="form-select">
                                        <option value="">Tidak ditautkan / menu khas kedai</option>
                                        @foreach($pusakas as $p)
                                            <option value="{{ $p->id }}" {{ (string) $presetPusakaId === (string) $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="menu_foto" class="form-label">Foto Menu (opsional, maks 2 MB)</label>
                                    <input type="file" id="menu_foto" name="foto_menu" class="form-control" accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="col-12">
                                    <label for="menu_deskripsi" class="form-label">Deskripsi Rasa &amp; Penyajian</label>
                                    <textarea id="menu_deskripsi" name="deskripsi_menu" rows="3" class="form-control" required
                                              placeholder="Jelaskan komponen bumbu, porsi, serta status kehalalannya.">{{ old('deskripsi_menu') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label for="menu_cerita" class="form-label">Catatan Asal-Usul / Tradisi Lokal (opsional untuk Admin / Moderator)</label>
                                    <textarea id="menu_cerita" name="cerita_opsional" rows="2" class="form-control"
                                              placeholder="Informasi tambahan seputar sejarah dan makna adat menu di kedai ini.">{{ old('cerita_opsional') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="menu_waktu_sajian" class="form-label">Biasanya Dimasak Kapan (opsional)</label>
                                    <input type="text" id="menu_waktu_sajian" name="waktu_sajian_opsional" value="{{ old('waktu_sajian_opsional') }}" class="form-control"
                                           placeholder="Mis. Sarapan pasar Onan atau acara pesta adat">
                                </div>
                                <div class="col-md-6">
                                    <label for="menu_profil_rasa" class="form-label">Gambaran Rasa (opsional)</label>
                                    <input type="text" id="menu_profil_rasa" name="profil_rasa_opsional" value="{{ old('profil_rasa_opsional') }}" class="form-control"
                                           placeholder="Mis. Gurih santan kunyit dengan getar andaliman">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Kirim Usulan Menu ke Admin / Moderator</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ $presetTab === 'tambah_kedai' ? 'show active' : '' }}" id="pane-kedai" role="tabpanel">
                        <form action="{{ route('kontribusi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="jenis" value="tambah_kedai">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label for="kedai_nama" class="form-label">Nama Kedai / Lapo / Rumah Makan</label>
                                    <input type="text" id="kedai_nama" name="nama_kedai" value="{{ old('nama_kedai') }}" class="form-control" required placeholder="Contoh: Kedai Ombus Oppung Silalahi">
                                </div>
                                <div class="col-md-5">
                                    <label for="kedai_halal" class="form-label">Status Kehalalan</label>
                                    <select id="kedai_halal" name="status_halal" class="form-select" required>
                                        <option value="halal" {{ old('status_halal') === 'halal' ? 'selected' : '' }}>100% Halal</option>
                                        <option value="halal_friendly" {{ old('status_halal') === 'halal_friendly' ? 'selected' : '' }}>Halal-Friendly (Bebas Babi/Lard)</option>
                                        <option value="non_halal" {{ old('status_halal') === 'non_halal' ? 'selected' : '' }}>Non-Halal (Kuliner Adat)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="kedai_wilayah" class="form-label">Kecamatan &amp; Kabupaten</label>
                                    <select id="kedai_wilayah" name="wilayah_id" class="form-select" required>
                                        @foreach($wilayahs as $w)
                                            <option value="{{ $w->id }}" {{ (string) old('wilayah_id') === (string) $w->id ? 'selected' : '' }}>{{ $w->kabupaten }} - {{ $w->nama_kecamatan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="kedai_kategori" class="form-label">Kategori Sajian</label>
                                    <select id="kedai_kategori" name="kategori_id" class="form-select" required>
                                        @foreach($kategoris as $k)
                                            <option value="{{ $k->id }}" {{ (string) old('kategori_id') === (string) $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="kedai_alamat" class="form-label">Alamat atau Patokan Lokasi</label>
                                    <input type="text" id="kedai_alamat" name="alamat" value="{{ old('alamat') }}" class="form-control" required placeholder="Contoh: Jalan Sisingamangaraja dekat Pasar Onan Balige">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="kedai_hmin" class="form-label">Harga Min (Rp)</label>
                                    <input type="number" id="kedai_hmin" name="harga_min" class="form-control" min="0" value="{{ old('harga_min', 15000) }}">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="kedai_hmax" class="form-label">Harga Max (Rp)</label>
                                    <input type="number" id="kedai_hmax" name="harga_max" class="form-control" min="0" value="{{ old('harga_max', 40000) }}">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="kedai_buka" class="form-label">Jam Buka</label>
                                    <input type="time" id="kedai_buka" name="jam_buka" class="form-control" value="{{ old('jam_buka', '08:00') }}">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="kedai_tutup" class="form-label">Jam Tutup</label>
                                    <input type="time" id="kedai_tutup" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', '20:00') }}">
                                </div>
                                <div class="col-md-7">
                                    <label for="kedai_menu_awal" class="form-label">1 Menu Andalan Kedai (opsional)</label>
                                    <input type="text" id="kedai_menu_awal" name="menu_awal" value="{{ old('menu_awal') }}" class="form-control" placeholder="Contoh: Ikan Nila Bakar Andaliman">
                                </div>
                                <div class="col-md-5">
                                    <label for="kedai_harga_awal" class="form-label">Harga Menu Andalan</label>
                                    <input type="number" id="kedai_harga_awal" name="harga_menu_awal" value="{{ old('harga_menu_awal') }}" class="form-control" min="0" placeholder="30000">
                                </div>
                                <div class="col-12">
                                    <label for="kedai_deskripsi" class="form-label">Gambaran Singkat Kedai &amp; Suasana</label>
                                    <textarea id="kedai_deskripsi" name="deskripsi" rows="3" class="form-control" required
                                              placeholder="Jelaskan keunikan racikan atau sejarah singkat berdirinya kedai ini.">{{ old('deskripsi') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Kirim Usulan Kedai Baru</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ $presetTab === 'sunting_kedai' ? 'show active' : '' }}" id="pane-sunting" role="tabpanel">
                        <form action="{{ route('kontribusi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="jenis" value="sunting_kedai">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="sunting_destinasi" class="form-label">Kedai yang Ingin Diperbarui</label>
                                    <select id="sunting_destinasi" name="destinasi_id" class="form-select" required>
                                        <option value="">Pilih kedai</option>
                                        @foreach($destinasis as $d)
                                            <option value="{{ $d->id }}" {{ (string) $presetDestinasiId === (string) $d->id ? 'selected' : '' }}>
                                                {{ $d->nama }} ({{ $d->wilayah->kabupaten ?? 'Toba' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="sunting_hmin" class="form-label">Harga Min Baru</label>
                                    <input type="number" id="sunting_hmin" name="harga_min" class="form-control" min="0" placeholder="Opsional">
                                </div>
                                <div class="col-md-3">
                                    <label for="sunting_hmax" class="form-label">Harga Max Baru</label>
                                    <input type="number" id="sunting_hmax" name="harga_max" class="form-control" min="0" placeholder="Opsional">
                                </div>
                                <div class="col-md-3">
                                    <label for="sunting_buka" class="form-label">Jam Buka Baru</label>
                                    <input type="time" id="sunting_buka" name="jam_buka" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label for="sunting_tutup" class="form-label">Jam Tutup Baru</label>
                                    <input type="time" id="sunting_tutup" name="jam_tutup" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label for="sunting_alamat" class="form-label">Pembaruan Alamat / Patokan (opsional)</label>
                                    <input type="text" id="sunting_alamat" name="alamat" class="form-control" placeholder="Isi jika ada pindah ruko atau patokan baru">
                                </div>
                                <div class="col-12">
                                    <label for="sunting_alasan" class="form-label">Catatan Sumber / Alasan Pembaruan</label>
                                    <input type="text" id="sunting_alasan" name="alasan_sunting" class="form-control" required
                                           placeholder="Contoh: Berkunjung pagi tadi, jam buka sekarang mulai 07:00 WIB dan harga porsi Rp 25.000.">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">
                                        {{ $user->isPenjagaRasa() ? 'Terapkan Pembaruan Wiki-Edit Sekarang' : 'Kirim Pembaruan untuk Validasi' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ $presetTab === 'lengkapi_cerita' ? 'show active' : '' }}" id="pane-cerita" role="tabpanel">
                        <form action="{{ route('kontribusi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="jenis" value="lengkapi_cerita">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="cerita_pusaka_id" class="form-label">Pilih Kuliner Khas Toba</label>
                                    <select id="cerita_pusaka_id" name="hidangan_pusaka_id" class="form-select" required>
                                        <option value="">Pilih hidangan</option>
                                        @foreach($pusakas as $p)
                                            <option value="{{ $p->id }}" {{ (string) $presetPusakaId === (string) $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="cerita_judul_tambahan" class="form-label">Judul Variasi Cerita Daerah</label>
                                    <input type="text" id="cerita_judul_tambahan" name="judul_tambahan" class="form-control" required
                                           placeholder="Contoh: Variasi Bawang Batak pada Arsik di Humbang Hasundutan">
                                </div>
                                <div class="col-12">
                                    <label for="cerita_isi_tambahan" class="form-label">Cerita Tradisi / Teknik Masak Lokal</label>
                                    <textarea id="cerita_isi_tambahan" name="isi_cerita" rows="3" class="form-control" required
                                              placeholder="Tuliskan cerita daerah, bahan khas lokal, atau kebiasaan penyajian di kampung Anda."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="cerita_istilah_baru" class="form-label">Istilah Bahasa Daerah Tambahan (opsional)</label>
                                    <input type="text" id="cerita_istilah_baru" name="istilah_baru" class="form-control"
                                           placeholder="Contoh: Rias (kecombrang), Haramot (asam potong tradisional)">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Kirim Pelengkap Cerita ke Admin / Moderator</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ $presetTab === 'nominasi_otentik' ? 'show active' : '' }}" id="pane-otentik" role="tabpanel">
                        <form action="{{ route('kontribusi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="jenis" value="nominasi_otentik">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="nom_destinasi" class="form-label">Kedai yang Diajukan</label>
                                    <select id="nom_destinasi" name="destinasi_id" class="form-select" required>
                                        <option value="">Pilih kedai</option>
                                        @foreach($destinasis as $d)
                                            <option value="{{ $d->id }}" {{ (string) $presetDestinasiId === (string) $d->id ? 'selected' : '' }}>
                                                {{ $d->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="nom_rempah" class="form-label">Bumbu Utama &amp; Cara Olah Asli yang Digunakan</label>
                                    <input type="text" id="nom_rempah" name="rempah_utama" class="form-control" required
                                           placeholder="Contoh: Menggunakan andaliman segar, asam cikala, dan tungku kayu.">
                                </div>
                                <div class="col-12">
                                    <label for="nom_alasan" class="form-label">Alasan Pengajuan ke Admin / Moderator</label>
                                    <textarea id="nom_alasan" name="alasan_otentik" rows="3" class="form-control" required
                                              placeholder="Ceritakan alasan resep kedai ini layak menyandang Label Khas Asli."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Ajukan Label Khas Asli</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="surface-flat p-3 p-md-4 mb-4">
                <h2 class="h5 mb-3">2. Riwayat Info Saya</h2>
                <div class="d-flex flex-column gap-3">
                    @forelse($usulanSaya as $item)
                        <div class="surface-warm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge-otentik">{{ $item->label_jenis }}</span>
                                <span class="small fw-bold text-uppercase">{{ $item->status }}</span>
                            </div>
                            <h3 class="h6 mb-1">{{ $item->judul }}</h3>
                            <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($item->ringkasan, 110) }}</p>
                            @if($item->catatan_admin)
                                <div class="story-callout py-2 px-3 mb-2">
                                    <span class="small"><strong>Admin / Moderator:</strong> {{ $item->catatan_admin }}</span>
                                </div>
                            @endif

                            @if($item->status !== 'disetujui')
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('kontribusi.edit', $item->id) }}" class="btn btn-outline-maroon btn-sm">Sunting</a>
                                    <form action="{{ route('kontribusi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan dan hapus usulan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Anda belum mengirim usulan info. Gunakan formulir di sebelah kiri untuk mulai berbagi info.</p>
                    @endforelse
                </div>
            </div>

            <div class="surface-flat p-3 p-md-4">
                <h2 class="h5 mb-2">3. Bantu Validasi Usulan Sesama Pengguna</h2>
                <p class="small text-muted-toba mb-3">Konfirmasi kebenaran info terkini agar usulan rekan pengguna cepat terverifikasi.</p>
                <div class="d-flex flex-column gap-2">
                    @forelse($antreanKomunitas as $lain)
                        <div class="surface-warm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small fw-bold">{{ $lain->judul }}</span>
                                <span class="badge-otentik">{{ $lain->jumlah_dukungan }}/2</span>
                            </div>
                            <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($lain->ringkasan, 90) }}</p>
                            <form action="{{ route('kontribusi.dukung', $lain->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-subtle btn-sm">Saya Konfirmasi Benar</button>
                            </form>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada usulan dari pengguna lain yang menunggu validasi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
