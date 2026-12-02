@extends('layouts.app')

@section('title', 'Paspor Jejak Rasa Kaldera | Toba Kuliner')

@section('content')
@php
    $totalPusaka = $pusakas->count();
    $jumlahTercatat = $jejakMap->count();
    $persen = $totalPusaka > 0 ? round(($jumlahTercatat / $totalPusaka) * 100) : 0;
@endphp

<div class="container py-4 py-lg-5">
    @include('partials.profil-nav')

    <div class="row g-4 mb-4 align-items-center">
        <div class="col-lg-8">
            <h1 class="mb-2">Paspor Jejak Rasa Kaldera</h1>
            <p class="text-muted-toba mb-0">
                Catat setiap hidangan warisan Danau Toba yang pernah Anda cicipi beserta kesan pribadinya.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="surface-flat p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold">{{ $user->label_pangkat }}</span>
                    <span class="fw-bold">{{ $jumlahTercatat }} / {{ $totalPusaka }} ({{ $persen }}%)</span>
                </div>
                <div class="progress" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                    <div class="progress-bar" style="width: {{ $persen }}%; background-color: var(--toba-primary);"></div>
                </div>
                <p class="small text-muted-toba mt-2 mb-0">
                    Reputasi Kontribusi: <strong>{{ $user->poin_kontribusi ?? 0 }} poin</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($pusakas as $item)
            @php $jejak = $jejakMap->get($item->id); @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card-toba h-100 d-flex flex-column">
                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="{{ $item->badge_halal_class }}">{{ $item->label_halal }}</span>
                            @if($jejak)
                                <span class="badge-halal-murni">Sudah Dicoba</span>
                            @else
                                <span class="badge-otentik">Belum Dicoba</span>
                            @endif
                        </div>
                        <h2 class="h5 mb-1">
                            <a href="{{ route('pusaka.show', $item->slug) }}" class="text-decoration-none" style="color: var(--toba-on-surface);">
                                {{ $item->nama }}
                            </a>
                        </h2>
                        <p class="small text-muted-toba mb-3">{{ $item->subjudul }}</p>

                        <form action="{{ route('pusaka.jejak', $item->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <label for="note-{{ $item->id }}" class="form-label">Catatan Pribadi</label>
                            <input type="text"
                                   id="note-{{ $item->id }}"
                                   name="catatan_pribadi"
                                   class="form-control mb-2"
                                   value="{{ $jejak->catatan_pribadi ?? '' }}"
                                   placeholder="Lokasi kedai atau kesan rasa...">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn {{ $jejak ? 'btn-subtle' : 'btn-maroon' }} btn-sm flex-grow-1">
                                    {{ $jejak ? 'Perbarui Catatan' : 'Tandai Sudah Dicoba' }}
                                </button>
                                <a href="{{ route('pusaka.show', $item->slug) }}" class="btn btn-outline-maroon btn-sm">Cerita</a>
                            </div>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="surface-flat p-4 text-center">Belum ada daftar hidangan pusaka.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
