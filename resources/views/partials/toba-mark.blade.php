@php
    $variant = $variant ?? 'header';
    $size = $size ?? 'md';
    $dim = $size === 'lg' ? ['w' => 44, 'h' => 36] : ['w' => 38, 'h' => 31];
@endphp
<svg width="{{ $dim['w'] }}"
     height="{{ $dim['h'] }}"
     viewBox="0 0 44 36"
     fill="none"
     xmlns="http://www.w3.org/2000/svg"
     class="toba-brand-svg {{ $variant === 'footer' ? 'toba-brand-svg--footer' : '' }}"
     aria-hidden="true"
     focusable="false">
    {{-- Atap pelana melengkung Rumah Bolon (tanjuk kiri-kanan) --}}
    <path d="M3 20C10 17 16 12 22 3C28 12 34 17 41 20L36 22C30 19.5 25.5 15 22 8.5C18.5 15 14 19.5 8 22L3 20Z"
          class="toba-mark-roof"/>
    {{-- Bidang dalam bubungan segitiga pelana --}}
    <path d="M9.5 21.5L22 9L34.5 21.5H9.5Z"
          class="toba-mark-gable"/>
    {{-- Ukiran wajik Gorga Sitompi di tengah bidang pelana --}}
    <path d="M22 12.5L25.5 16L22 19.5L18.5 16L22 12.5Z"
          class="toba-mark-gold"/>
    {{-- Papan Gorga tiga jalur (nabirong / narara) --}}
    <rect x="9" y="21.5" width="26" height="2.8" rx="0.8" class="toba-mark-beam"/>
    {{-- Tiang kolong Rumah Bolon & dasar lantai --}}
    <path d="M13 24.5V32M22 24.5V32M31 24.5V32M8 32H36"
          stroke-width="2.1"
          stroke-linecap="round"
          class="toba-mark-pillars"/>
</svg>
