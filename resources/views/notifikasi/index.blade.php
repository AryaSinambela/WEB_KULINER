@extends('layouts.app')

@section('title', 'Pusat Notifikasi | Toba Kuliner')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 820px;">
    @include('partials.profil-nav')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Pusat Notifikasi</h1>
            <p class="small text-muted-toba mb-0">Pembaruan status usulan kontribusi, balasan komunitas, dan saran rencana kunjungan.</p>
        </div>
        @if($notifikasis->whereNull('dibaca_pada')->count() > 0)
            <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-maroon btn-sm">Tandai Semua Dibaca</button>
            </form>
        @endif
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($notifikasis as $notif)
            @php $belumDibaca = is_null($notif->dibaca_pada); @endphp
            <article class="surface-flat p-3 p-md-4 {{ $belumDibaca ? 'border-danger' : '' }}">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <h2 class="h6 mb-0">{{ $notif->judul }}</h2>
                    <div class="d-flex align-items-center gap-2">
                        @if($belumDibaca)
                            <span class="badge-non-halal">Belum Dibaca</span>
                        @else
                            <span class="badge-halal-murni">Sudah Dibaca</span>
                        @endif
                    </div>
                </div>
                <p class="small mb-2">{{ $notif->pesan }}</p>
                <span class="small text-muted-toba">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</span>
            </article>
        @empty
            <div class="surface-flat p-5 text-center">
                <h2 class="h5 mb-2">Belum Ada Notifikasi</h2>
                <p class="small text-muted-toba mb-3">Pemberitahuan jawaban forum, validasi usulan, dan keputusan Dewan Kurator akan tampil di sini.</p>
                <a href="{{ route('komunitas.index') }}" class="btn btn-maroon btn-sm">Buka Ruang Komunitas</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
