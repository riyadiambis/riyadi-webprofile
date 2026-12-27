<header class="kepala {{ $warna }}">
    @include('partials.menu')
    <div class="lebar kepala-isi">
        <h1>{{ $judulHalaman }}</h1>
        <p>{{ $pengantar }}</p>
    </div>
    @include('partials.hiasan.awan')
</header>
