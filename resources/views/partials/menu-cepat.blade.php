<nav class="cepat" aria-label="Menu cepat" data-cepat>
    <a class="logo" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
    <a href="{{ route('beranda') }}" @if ($bagian === 'beranda') aria-current="page" @endif>Beranda</a>
    <a href="{{ route('beranda') }}#layanan" @if ($bagian === 'layanan') aria-current="true" @endif>Layanan</a>
    <a href="{{ route('project') }}" @if ($bagian === 'project') aria-current="page" @endif>Project</a>
    <a class="lebih" href="{{ route('journal') }}" @if ($bagian === 'journal') aria-current="true" @endif>Journal</a>
    <a href="{{ route('galeri') }}" @if ($bagian === 'galeri') aria-current="page" @endif>Galeri</a>
    <a class="cepat-hubungi" href="#kontak">Hubungi</a>
</nav>
