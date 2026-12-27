<nav class="menu lebar" aria-label="Utama">
    <a class="logo" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
    <button class="tombol-menu" type="button" data-buka-menu aria-expanded="false" aria-controls="daftar-menu" aria-label="Buka menu">
        <svg aria-hidden="true" width="22" height="22" viewBox="0 0 22 22"><path class="grs1" d="M3 7h16"/><path class="grs2" d="M3 15h11"/></svg>
    </button>
    <div class="menu-daftar" id="daftar-menu">
        <a class="khusus-hp" href="{{ route('beranda') }}" @if ($bagian === 'beranda') aria-current="page" @endif>Beranda</a>
        <a href="{{ route('beranda') }}#layanan" @if ($bagian === 'layanan') aria-current="true" @endif>Layanan</a>
        <a href="{{ route('project') }}" @if ($bagian === 'project') aria-current="page" @endif>Project</a>
        <a href="{{ route('journal') }}" @if ($bagian === 'journal') aria-current="true" @endif>Journal</a>
        <a href="{{ route('galeri') }}" @if ($bagian === 'galeri') aria-current="page" @endif>Galeri</a>
        <a class="menu-hubungi" href="#kontak">Hubungi</a>
    </div>
</nav>
