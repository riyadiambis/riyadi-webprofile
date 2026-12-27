@props(['urls', 'ukuran' => '100vw', 'alt' => '', 'penuh' => false])
{{-- Browser memilih sendiri ukuran yang pas, jadi HP tidak mengunduh gambar laptop. --}}
<img {{ $attributes->merge(['loading' => 'lazy', 'decoding' => 'async']) }}
    src="{{ $urls['sedang'] }}"
    srcset="{{ $urls['thumb'] }} 400w, {{ $urls['sedang'] }} 900w{{ $penuh ? ', '.$urls['penuh'].' 1600w' : '' }}"
    sizes="{{ $ukuran }}" alt="{{ $alt }}">
