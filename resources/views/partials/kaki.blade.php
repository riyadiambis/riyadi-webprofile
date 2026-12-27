<footer class="kaki" id="kontak">
    <picture class="kaki-latar">
        <source media="(min-width: 768px)" srcset="{{ Vite::asset('resources/aset/pagi.avif') }}">
        <img loading="lazy" decoding="async" src="{{ Vite::asset('resources/aset/pagi-hp.avif') }}" alt="">
    </picture>
    @include('partials.hiasan.pesawat', ['kelas' => 'p3'])
    <div class="lebar">
        <div class="kaki-isi">
            <h2>{{ $teks['penutup_judul'] }}</h2>
            <p>{{ $teks['penutup'] }}</p>
            @include('partials.kontak')
            <ul class="sosial">
                @foreach ($profil->tautanSosial() as $tautan)
                    <li><a href="{{ $tautan['url'] }}" rel="noopener me">{{ $tautan['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
