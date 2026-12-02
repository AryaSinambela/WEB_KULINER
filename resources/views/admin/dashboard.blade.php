@extends('layouts.app')

@section('title', 'Ringkasan Kurasi | Konsol Dewan Kurator')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Konsol Dewan Kurator Toba Kuliner</h1>
            <p class="small text-muted-toba mb-0">Tinjau kontribusi pengguna, kelola Cerita Induk Hidangan Pusaka, dan pantau sebaran kedai.</p>
        </div>
        <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-maroon btn-sm">
            Buka Meja Kurator ({{ $rekap['usulan_menunggu'] + $rekap['destinasi_menunggu'] + $rekap['label_menunggu'] }} Antrean)
        </a>
    </div>

    {{-- Keputusan Kurator Teratas: Antrean Usulan Pengguna Menunggu Persetujuan --}}
    <section class="surface-flat p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 mb-0">Antrean Kontribusi Pengguna Terbaru ({{ $rekap['usulan_menunggu'] }})</h2>
                <p class="small text-muted-toba mb-0">Usulan kedai baru, menu baru, pelengkap cerita daerah, dan nominasi Label Otentik.</p>
            </div>
            <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-outline-maroon btn-sm">Kelola Semua di Meja Kurator</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle small table-mobile-cards mb-0">
                <thead>
                    <tr>
                        <th>Judul Usulan</th>
                        <th>Jenis</th>
                        <th>Pengusul</th>
                        <th>Dukungan</th>
                        <th class="text-end">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usulanMenunggu as $u)
                        <tr>
                            <td data-label="Judul Usulan">
                                <strong>{{ $u->judul }}</strong>
                                <span class="d-block text-muted-toba">{{ \Illuminate\Support\Str::limit($u->ringkasan, 80) }}</span>
                            </td>
                            <td data-label="Jenis"><span class="badge-otentik">{{ $u->label_jenis }}</span></td>
                            <td data-label="Pengusul">{{ $u->user->nama ?? 'Pengguna' }}</td>
                            <td data-label="Dukungan">{{ $u->jumlah_dukungan }} validasi</td>
                            <td data-label="Tindakan" class="text-end">
                                <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-maroon btn-sm">Tinjau &amp; Sahkan</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted-toba py-3">Seluruh usulan kontribusi pengguna sudah selesai ditinjau.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 4 Kartu Metrik Faktual --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Kedai Terpublikasi</span>
                <strong class="h3 text-maroon mb-0">{{ $rekap['total_destinasi'] }}</strong>
                <span class="small text-muted-toba d-block">{{ $rekap['total_otentik'] }} Otentik Batak</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Hidangan Pusaka</span>
                <strong class="h3 text-maroon mb-0">{{ $rekap['total_pusaka'] }}</strong>
                <span class="small text-muted-toba d-block">Cerita Induk Terkurasi</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Antrean Kurasi</span>
                <strong class="h3 text-maroon mb-0">{{ $rekap['usulan_menunggu'] + $rekap['destinasi_menunggu'] + $rekap['label_menunggu'] }}</strong>
                <span class="small text-muted-toba d-block">{{ $rekap['usulan_menunggu'] }} usulan | {{ $rekap['destinasi_menunggu'] }} kedai</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-flat p-3">
                <span class="small text-muted-toba d-block">Rata-rata Ulasan</span>
                <strong class="h3 text-maroon mb-0">{{ $rekap['rata_rating'] !== null ? number_format($rekap['rata_rating'], 1) . '/5' : 'Belum ada' }}</strong>
                <span class="small text-muted-toba d-block">{{ $rekap['total_ulasan'] }} ulasan tampil</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">Sebaran Kedai per Kecamatan</h2>
                <table class="table table-sm align-middle small table-mobile-cards mb-0">
                    <thead>
                        <tr>
                            <th>Kecamatan</th>
                            <th>Kabupaten</th>
                            <th class="text-end">Kedai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sebaranWilayah as $w)
                            <tr>
                                <td data-label="Kecamatan" class="fw-semibold">{{ $w->nama_kecamatan }}</td>
                                <td data-label="Kabupaten">{{ $w->kabupaten }}</td>
                                <td data-label="Kedai" class="text-end"><span class="badge-otentik">{{ $w->destinasi_count }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted-toba py-3">Belum ada data wilayah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">Distribusi Kategori Sajian</h2>
                @forelse($kategoriPopuler as $kat)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $kat->nama }}</span>
                            <span class="text-muted-toba">{{ $kat->destinasi_count }} Kedai</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: {{ min($kat->destinasi_count * 15, 100) }}%; background-color: var(--toba-primary);"></div>
                        </div>
                    </div>
                @empty
                    <p class="small text-muted-toba mb-0">Belum ada data kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection