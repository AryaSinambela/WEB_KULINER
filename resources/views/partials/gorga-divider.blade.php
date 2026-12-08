@php
    $spacingClass = $spacingClass ?? 'my-2';
@endphp
<div class="gorga-divider {{ $spacingClass }}" aria-hidden="true">
    <span class="gorga-divider-line"></span>
    <svg width="112" height="16" viewBox="0 0 112 16" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
        {{-- Ragam motif Gorga Ipon-ipon kiri --}}
        <path d="M2 12L8 4L14 12L20 4L26 12L32 4L38 12" stroke="var(--toba-gold-border)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        {{-- Poros wajik Desa Na Ualu di tengah --}}
        <path d="M56 1.5L63.5 8L56 14.5L48.5 8L56 1.5Z" fill="var(--toba-primary)" fill-opacity="0.14" stroke="var(--toba-primary)" stroke-width="1.6"/>
        <circle cx="56" cy="8" r="2" fill="var(--toba-gold-border)"/>
        {{-- Ragam motif Gorga Ipon-ipon kanan --}}
        <path d="M74 12L80 4L86 12L92 4L98 12L104 4L110 12" stroke="var(--toba-gold-border)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="gorga-divider-line"></span>
</div>
