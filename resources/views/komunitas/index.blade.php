@extends('layouts.app')

@section('title', 'Ruang Komunitas: Tanya Warga Lokal & Jurnal Cerita | Toba Kuliner')

@section('content')
@php
    $topikList = ['Rekomendasi', 'Status Halal', 'Adat & Budaya', 'Hari Onan & Waktu'];
@endphp

<section class="py-4 py-lg-5 border-bottom" style="background-color: var(--toba-surface-container);">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-lg-8">
                <h1 class="mb-2">Ruang Interaksi Komunitas Warga Lokal &amp; Wisatawan</h1>
                <p class="text-muted-toba mb-0">
                    Tempat bertanya langsung soal kondisi lapangan kedai, kepastian bahan masakan halal, tata krama adat, serta berbagi jurnal cerita pengalaman mencicipi kuliner Danau Toba.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('kontribusi.index') }}" class="btn btn-maroon">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Usul Menu / Sunting Kedai
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <div class="row g-4">
        {{-- Kolom Kiri: Tanya Warga Lokal + Form Tanya --}}
        <div class="col-lg-8">
            <div class="surface-flat p-3 p-md-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h4 mb-0">Tanya Warga Lokal</h2>
                    @auth
                        <button class="btn btn-maroon btn-sm"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#formTanyaBaru"
                                aria-expanded="false"
                                aria-controls="formTanyaBaru">
                            <i class="bi bi-chat-dots" aria-hidden="true"></i> Buat Pertanyaan Baru
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-maroon btn-sm">Masuk untuk Bertanya</a>
                    @endauth
                </div>

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 mb-3 small" role="alert">
                        <strong>Periksa kembali isian Anda:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @auth
                    <div class="collapse mb-4 {{ $errors->hasAny(['judul', 'isi', 'topik']) ? 'show' : '' }}" id="formTanyaBaru">
                        <form action="{{ route('komunitas.tanya.store') }}" method="POST" class="surface-warm p-3 p-md-4 rounded-3">
                            @csrf
                            <h3 class="h6 mb-3">Ajukan Pertanyaan ke Komunitas</h3>
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="tanya_judul" class="form-label">Judul Pertanyaan</label>
                                    <input type="text" id="tanya_judul" name="judul" value="{{ old('judul') }}" class="form-control" required
                                           placeholder="Contoh: Di mana saksang atau arsik yang aman untuk rombongan halal di Samosir?">
                                </div>
                                <div class="col-md-4">
                                    <label for="tanya_topik" class="form-label">Topik</label>
                                    <select id="tanya_topik" name="topik" class="form-select" required>
                                        @foreach($topikList as $t)
                                            <option value="{{ $t }}" {{ old('topik') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="tanya_kabupaten" class="form-label">Kabupaten Tujuan (opsional)</label>
                                    <select id="tanya_kabupaten" name="kabupaten" class="form-select">
                                        <option value="">Lintas Kawasan Toba</option>
                                        @foreach($kabupatens as $kab)
                                            <option value="{{ $kab }}" {{ old('kabupaten') === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="tanya_destinasi" class="form-label">Kedai Terkait (opsional)</label>
                                    <select id="tanya_destinasi" name="destinasi_id" class="form-select">
                                        <option value="">Umum / Tidak Spesifik Kedai</option>
                                        @foreach($destinasis as $d)
                                            <option value="{{ $d->id }}" {{ (string) old('destinasi_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="tanya_isi" class="form-label">Detail Pertanyaan</label>
                                    <textarea id="tanya_isi" name="isi" rows="3" class="form-control" required
                                              placeholder="Ceritakan waktu berkunjung, jumlah rombongan, atau pantangan makanan agar warga lokal bisa menjawab tepat.">{{ old('isi') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Terbitkan Pertanyaan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endauth

                {{-- Filter Forum --}}
                <form method="GET" action="{{ route('komunitas.index') }}" class="row g-2 mb-4 pb-3 border-bottom">
                    <div class="col-md-4">
                        <label for="filterQ" class="form-label visually-hidden">Cari topik diskusi</label>
                        <input type="text" id="filterQ" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kata kunci pertanyaan...">
                    </div>
                    <div class="col-md-3">
                        <label for="filterTopik" class="form-label visually-hidden">Filter topik</label>
                        <select id="filterTopik" name="topik" class="form-select">
                            <option value="">Semua Topik</option>
                            @foreach($topikList as $t)
                                <option value="{{ $t }}" {{ request('topik') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filterKab" class="form-label visually-hidden">Filter kabupaten</label>
                        <select id="filterKab" name="kabupaten" class="form-select">
                            <option value="">Semua Kabupaten</option>
                            @foreach($kabupatens as $kab)
                                <option value="{{ $kab }}" {{ request('kabupaten') === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-subtle w-100">Saring</button>
                    </div>
                </form>

                {{-- Daftar Diskusi --}}
                <div class="d-flex flex-column gap-3">
                    @forelse($pertanyaans as $tanya)
                        <article class="surface-warm p-3 p-md-4 rounded-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge-otentik">{{ $tanya->topik }}</span>
                                    @if($tanya->kabupaten)
                                        <span class="badge-halal-ramah">{{ $tanya->kabupaten }}</span>
                                    @endif
                                    @if($tanya->is_terjawab)
                                        <span class="badge-halal-murni">Terjawab</span>
                                    @endif
                                </div>
                                <span class="small text-muted-toba">{{ $tanya->created_at?->diffForHumans() }}</span>
                            </div>

                            <h3 class="h5 mb-2">{{ $tanya->judul }}</h3>
                            <p class="small mb-2">{{ $tanya->isi }}</p>
                            <p class="small text-muted-toba mb-3">
                                Ditanyakan oleh <strong>{{ $tanya->user->nama ?? 'Pengguna Toba Kuliner' }}</strong>
                                @if($tanya->destinasi)
                                    | Kedai: <a href="{{ route('destinasi.show', $tanya->destinasi_id) }}">{{ $tanya->destinasi->nama }}</a>
                                @endif
                            </p>

                            @auth
                                @if((int) $tanya->user_id === (int) auth()->id())
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <button type="button"
                                                class="btn btn-subtle btn-sm"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#editTanya-{{ $tanya->id }}">
                                            Sunting Pertanyaan
                                        </button>
                                        <form action="{{ route('komunitas.tanya.destroy', $tanya->id) }}" method="POST" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                        </form>
                                    </div>
                                    <div class="collapse mb-3" id="editTanya-{{ $tanya->id }}">
                                        <form action="{{ route('komunitas.tanya.update', $tanya->id) }}" method="POST" class="surface-flat p-3">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-2">
                                                <label for="editJudul-{{ $tanya->id }}" class="form-label">Ubah Judul</label>
                                                <input type="text" id="editJudul-{{ $tanya->id }}" name="judul" class="form-control" value="{{ $tanya->judul }}" required>
                                            </div>
                                            <input type="hidden" name="topik" value="{{ $tanya->topik }}">
                                            <input type="hidden" name="kabupaten" value="{{ $tanya->kabupaten }}">
                                            <div class="mb-2">
                                                <label for="editIsi-{{ $tanya->id }}" class="form-label">Ubah Isi Pertanyaan</label>
                                                <textarea id="editIsi-{{ $tanya->id }}" name="isi" rows="2" class="form-control" required>{{ $tanya->isi }}</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-maroon btn-sm">Simpan Perubahan</button>
                                        </form>
                                    </div>
                                @endif
                            @endauth

                            {{-- Daftar Jawaban --}}
                            <div class="border-top pt-3 d-flex flex-column gap-2">
                                @forelse($tanya->jawabans as $jawab)
                                    <div class="surface-flat p-3 {{ $jawab->is_terbaik ? 'border-success' : '' }}">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                            <span class="small fw-bold">
                                                {{ $jawab->user->nama ?? 'Anggota Komunitas' }}
                                                <span class="text-muted-toba fw-normal">({{ $jawab->user->tipe_penilai === 'lokal' ? 'Warga Lokal' : 'Wisatawan' }})</span>
                                            </span>
                                            @if($jawab->is_terbaik)
                                                <span class="badge-halal-murni">Solusi Pilihan</span>
                                            @endif
                                        </div>
                                        <p class="small mb-2">{{ $jawab->isi }}</p>
                                        <div class="d-flex flex-wrap gap-2">
                                            @auth
                                                <form action="{{ route('komunitas.jawab.vote', $jawab->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ in_array($jawab->id, $votedJawabanIds, true) ? 'btn-maroon' : 'btn-subtle' }}">
                                                        <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                                        Membantu ({{ $jawab->votes_count }})
                                                    </button>
                                                </form>
                                                @if(((int) $tanya->user_id === (int) auth()->id() || auth()->user()->isAdmin()) && !$jawab->is_terbaik)
                                                    <form action="{{ route('komunitas.jawab.terbaik', $jawab->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-outline-maroon btn-sm">Tandai Jawaban Terbaik</button>
                                                    </form>
                                                @endif
                                            @else
                                                <span class="small text-muted-toba">{{ $jawab->votes_count }} orang terbantu</span>
                                            @endauth
                                        </div>
                                    </div>
                                @empty
                                    <p class="small text-muted-toba mb-1">Belum ada jawaban warga lokal. Jadilah yang pertama membantu menjawab.</p>
                                @endforelse

                                @auth
                                    <form action="{{ route('komunitas.jawab.store', $tanya->id) }}" method="POST" class="d-flex flex-column flex-sm-row gap-2 mt-2">
                                        @csrf
                                        <label for="jawab-{{ $tanya->id }}" class="visually-hidden">Tulis jawaban Anda</label>
                                        <input type="text" id="jawab-{{ $tanya->id }}" name="isi" class="form-control" required
                                               placeholder="Bagikan pengalaman atau info lapangan Anda...">
                                        <button type="submit" class="btn btn-outline-maroon flex-shrink-0">Jawab</button>
                                    </form>
                                @endauth
                            </div>
                        </article>
                    @empty
                        <div class="surface-warm p-4 text-center">
                            <p class="fw-bold mb-1">Belum ada pertanyaan untuk filter ini.</p>
                            <p class="small text-muted-toba mb-0">Coba hapus filter atau mulai pertanyaan pertama.</p>
                        </div>
                    @endforelse
                </div>

                @if($pertanyaans->hasPages())
                    <div class="mt-4">{{ $pertanyaans->links() }}</div>
                @endif
            </div>

            {{-- Jurnal Cerita Pengalaman User --}}
            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h4 mb-1">Jurnal Cerita Pengalaman Kuliner</h2>
                        <p class="small text-muted-toba mb-0">Kisah pribadi wisatawan dan warga lokal saat menyusuri rasa Kaldera Toba.</p>
                    </div>
                    @auth
                        <button class="btn btn-outline-maroon btn-sm"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#formCeritaBaru">
                            Tulis Jurnal Cerita
                        </button>
                    @endauth
                </div>

                @auth
                    <div class="collapse mb-4" id="formCeritaBaru">
                        <form action="{{ route('komunitas.cerita.store') }}" method="POST" class="surface-warm p-3 p-md-4 rounded-3">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="cerita_judul" class="form-label">Judul Cerita Pengalaman</label>
                                    <input type="text" id="cerita_judul" name="judul" class="form-control" required
                                           placeholder="Contoh: Hangatnya Mie Gomak Pagi Hari di Pasar Balige">
                                </div>
                                <div class="col-md-6">
                                    <label for="cerita_pusaka" class="form-label">Tautkan Hidangan Pusaka (opsional)</label>
                                    <select id="cerita_pusaka" name="hidangan_pusaka_id" class="form-select">
                                        <option value="">Pilih hidangan</option>
                                        @foreach($pusakas as $p)
                                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="cerita_destinasi" class="form-label">Tautkan Kedai (opsional)</label>
                                    <select id="cerita_destinasi" name="destinasi_id" class="form-select">
                                        <option value="">Pilih kedai</option>
                                        @foreach($destinasis as $d)
                                            <option value="{{ $d->id }}">{{ $d->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="cerita_isi" class="form-label">Cerita Lengkap Anda</label>
                                    <textarea id="cerita_isi" name="isi" rows="4" class="form-control" required
                                              placeholder="Tuliskan suasana tempat, cita rasa bumbu, dan cerita unik saat berkunjung."></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="cerita_tips" class="form-label">Tips Singkat untuk Pengunjung Berikutnya (opsional)</label>
                                    <input type="text" id="cerita_tips" name="tips_singkat" class="form-control"
                                           placeholder="Contoh: Datang sebelum jam 09:00 agar masih dapat porsi pertama.">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-maroon">Bagikan Cerita</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endauth

                <div class="row g-3">
                    @forelse($ceritas as $cerita)
                        <div class="col-md-6">
                            <article class="surface-warm p-3 h-100 rounded-3 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold">{{ $cerita->user->nama ?? 'Penjelajah Rasa' }}</span>
                                    <span class="small text-muted-toba">{{ $cerita->created_at?->format('d M Y') }}</span>
                                </div>
                                <h3 class="h6 mb-2">{{ $cerita->judul }}</h3>
                                <p class="small mb-2">{{ $cerita->isi }}</p>
                                @if($cerita->tips_singkat)
                                    <div class="story-callout mb-3 py-2 px-3">
                                        <span class="small"><strong>Tips:</strong> {{ $cerita->tips_singkat }}</span>
                                    </div>
                                @endif
                                <div class="mt-auto pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    @auth
                                        <form action="{{ route('komunitas.cerita.suka', $cerita->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-subtle btn-sm">
                                                <i class="bi bi-heart" aria-hidden="true"></i> Apresiasi ({{ $cerita->suka_count }})
                                            </button>
                                        </form>
                                        @if((int) $cerita->user_id === (int) auth()->id())
                                            <form action="{{ route('komunitas.cerita.destroy', $cerita->id) }}" method="POST" onsubmit="return confirm('Hapus jurnal cerita ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="small text-muted-toba">{{ $cerita->suka_count }} apresiasi pembaca</span>
                                    @endauth
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="small text-muted-toba mb-0">Belum ada jurnal cerita komunitas.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Meja Validasi Kolaboratif Sesama User --}}
        <div class="col-lg-4">
            <div class="surface-flat p-3 p-md-4 mb-4">
                <span class="badge-otentik mb-2">Gotong Royong Data Lapangan</span>
                <h2 class="h5 mb-2">Bantu Validasi Usulan Komunitas</h2>
                <p class="small text-muted-toba mb-3">
                    Untuk pembaruan info lapangan kedai (jam buka atau kisaran harga), cukup validasi dari 2 warga lokal/pengguna agar langsung terbit tanpa menunggu antrean panjang.
                </p>

                <div class="d-flex flex-column gap-3">
                    @forelse($antreanValidasi as $usulan)
                        <div class="surface-warm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge-otentik">{{ $usulan->label_jenis }}</span>
                                <span class="small fw-semibold">{{ $usulan->jumlah_dukungan }}/2 validasi</span>
                            </div>
                            <h3 class="h6 mb-1">{{ $usulan->judul }}</h3>
                            <p class="small text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($usulan->ringkasan, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="small text-muted-toba">Oleh {{ $usulan->user->nama ?? 'Pengguna' }}</span>
                                @auth
                                    @if((int) $usulan->user_id !== (int) auth()->id())
                                        <form action="{{ route('kontribusi.dukung', $usulan->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-maroon btn-sm">Validasi Info Ini</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Semua usulan komunitas telah ditinjau.</p>
                    @endforelse
                </div>

                <a href="{{ route('kontribusi.index') }}" class="btn btn-maroon w-100 mt-3">
                    Kirim Usulan atau Wiki-Edit Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
