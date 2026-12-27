<header class="kepala {{ $warna }}">
    <a class="logo logo-hp" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
    <div class="lebar kepala-isi">
        <h1>{{ $judulHalaman }}</h1>
        <p>{{ $pengantar }}</p>
    </div>
    @include('partials.hiasan.awan')
</header>
