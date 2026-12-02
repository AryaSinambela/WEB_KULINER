@extends('layouts.app')

@section('title', 'Moderasi Ulasan & Komunitas | Konsol Admin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="mb-4">
        <h1 class="h3 mb-1">Moderasi Ulasan, Jurnal Cerita, &amp; Forum Komunitas</h1>
        <p class="small text-muted-toba mb-0">Menjaga kualitas ulasan berbobot budaya serta ketertiban diskusi antar pengguna.</p>
    </div>

    {{-- 1. Moderasi Ulasan Kedai --}}
    <section class="surface-flat p-3 p-md-4 mb-4">
        <h2 class="h5 mb-3">1. Ulasan Kedai ({{ $ulasans->total() }})</h2>
        <table class="table align-middle small table-mobile-cards mb-0">
            <thead>
                <tr>
                    <th>Kedai</th>
                    <th>Pengulas</th>
                    <th>Skor</th>
                    <th>Komentar</th>
                    <th>Status</th>
                    <th class="text-end">Moderasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasans as $u)
                    <tr>
                        <td data-label="Kedai">
                            <a href="{{ route('destinasi.show', $u->destinasi_id) }}" class="fw-bold">{{ $u->destinasi->nama ?? '-' }}</a>
                        </td>
                        <td data-label="Pengulas">{{ $u->user->nama ?? '-' }} ({{ ucfirst($u->tipe_penilai) }})</td>
                        <td data-label="Skor">{{ $u->rating_umum }}.0 / 5</td>
                        <td data-label="Komentar">{{ \Illuminate\Support\Str::limit($u->komentar, 120) }}</td>
                        <td data-label="Status"><span class="badge-otentik text-uppercase">{{ $u->status_moderasi }}</span></td>
                        <td data-label="Moderasi" class="text-end">
                            <form action="{{ route('admin.ulasan.moderasi', $u->id) }}" method="POST" class="d-flex flex-wrap gap-1 justify-content-end">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status_moderasi" value="tampil" class="btn btn-subtle btn-sm">Tampil</button>
                                <button type="submit" name="status_moderasi" value="ditahan" class="btn btn-outline-maroon btn-sm">Tahan</button>
                                <button type="submit" name="status_moderasi" value="dihapus" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted-toba py-4">Belum ada ulasan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3 d-flex justify-content-center">{{ $ulasans->links() }}</div>
    </section>

    {{-- 2. Moderasi Jurnal Cerita Pengalaman & Forum Tanya --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">2. Jurnal Cerita Komunitas</h2>
                <div class="d-flex flex-column gap-2">
                    @forelse($ceritas as $c)
                        <div class="surface-warm p-3 rounded-3 small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $c->judul }}</strong>
                                <span class="badge-otentik">{{ $c->status_moderasi }}</span>
                            </div>
                            <p class="text-muted-toba mb-2">{{ \Illuminate\Support\Str::limit($c->isi, 100) }}</p>
                            <form action="{{ route('admin.cerita.moderasi', $c->id) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status_moderasi" value="{{ $c->status_moderasi === 'tampil' ? 'ditahan' : 'tampil' }}" class="btn btn-outline-maroon btn-sm">
                                    {{ $c->status_moderasi === 'tampil' ? 'Tahan Tayang' : 'Tayangkan Kembali' }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada jurnal cerita komunitas.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-lg-6">
            <section class="surface-flat p-3 p-md-4 h-100">
                <h2 class="h5 mb-3">3. Topik Tanya Warga Lokal</h2>
                <div class="d-flex flex-column gap-2">
                    @forelse($tanyas as $t)
                        <div class="surface-warm p-3 rounded-3 small d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <strong class="d-block">{{ $t->judul }}</strong>
                                <span class="text-muted-toba">{{ $t->user->nama ?? 'Pengguna' }} | {{ $t->jawabans_count }} jawaban</span>
                            </div>
                            <form action="{{ route('admin.tanya.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus topik diskusi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="small text-muted-toba mb-0">Belum ada topik diskusi.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection