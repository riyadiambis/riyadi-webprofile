{{-- Satu-satunya menu situs. Isi dan urutannya sama di semua halaman dan semua ukuran layar. --}}
<nav class="menu" aria-label="Utama" data-menu>
    <span class="penanda" aria-hidden="true"></span>
    <a class="logo" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
    <a data-tab="beranda" href="{{ route('beranda') }}" @if ($bagian === 'beranda') aria-current="page" @endif>Beranda</a>
    <a data-tab="layanan" href="{{ route('beranda') }}#layanan" @if ($bagian === 'layanan') aria-current="true" @endif>Layanan</a>
    <a data-tab="project" href="{{ route('project') }}" @if ($bagian === 'project') aria-current="page" @endif>Project</a>
    <a data-tab="journal" href="{{ route('journal') }}" @if ($bagian === 'journal') aria-current="true" @endif>Journal</a>
    <a data-tab="galeri" href="{{ route('galeri') }}" @if ($bagian === 'galeri') aria-current="page" @endif>Galeri</a>
    <a class="menu-hubungi" data-tab="kontak" href="#kontak" aria-label="Hubungi">
        <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24"><path d="M4 5h16v11H10l-5 4v-4H4z"/></svg>
        <span>Hubungi</span>
    </a>
</nav>
