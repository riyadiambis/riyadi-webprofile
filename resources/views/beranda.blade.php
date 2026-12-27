@php($bagian = 'beranda')
@extends('layouts.publik', [
    'judul' => 'Rahmat Riyadi, '.$teks['jabatan'],
    'deskripsi' => $teks['seo_deskripsi'],
    'kanonik' => route('beranda').'/',
])

@push('kepala')
    <link rel="preload" as="image" type="image/avif" href="{{ Vite::asset('resources/aset/malam.avif') }}" media="(min-width: 640px)" fetchpriority="high">
    <link rel="preload" as="image" type="image/avif" href="{{ Vite::asset('resources/aset/malam-hp.avif') }}" media="(max-width: 639px)" fetchpriority="high">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Rahmat Riyadi',
        'jobTitle' => $teks['jabatan'],
        'description' => $teks['seo_deskripsi'],
        'url' => route('beranda').'/',
        'email' => $profil->email,
        'sameAs' => array_column($profil->tautanSosial(), 'url'),
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('atas')
    <header class="hero" data-gerak>
        <picture class="hero-latar">
            <source media="(min-width: 640px)" srcset="{{ Vite::asset('resources/aset/malam.avif') }}">
            <img fetchpriority="high" src="{{ Vite::asset('resources/aset/malam-hp.avif') }}" alt="">
        </picture>
        @include('partials.hiasan.bintang')
        @include('partials.hiasan.pesawat', ['kelas' => 'p1'])
        <div class="orang">
            <img fetchpriority="high" src="{{ $profil->fotoUrls()['penuh'] ?? Vite::asset('resources/aset/h-laptop.avif') }}" alt="Rahmat Riyadi">
        </div>
        <a class="logo logo-hp" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
        <div class="lebar">
            <div class="hero-isi">
                <p class="jabatan naik">{{ $teks['jabatan'] }}</p>
                <h1 class="naik">Rahmat Riyadi</h1>
                <p class="naik">{{ $teks['perkenalan'] }}</p>
                <div class="deret naik">
                    <a class="tb kuning" href="#kontak">Diskusikan project</a>
                    <a class="tb samar" href="{{ route('project') }}">Lihat hasil kerja</a>
                </div>
            </div>
        </div>
        @include('partials.hiasan.awan')
    </header>
@endsection

@section('isi')
    <section class="blok kerja" aria-labelledby="j-kerja">
        @include('partials.hiasan.pita-atas')
        @include('partials.hiasan.pita-atas-hp')
        <svg class="pita pita-turun" aria-hidden="true" viewBox="0 0 100 1000" preserveAspectRatio="none"><path fill="#d33f43" d="M43.4 0C25 250 70 480 56 700S40 900 46 1000H58.4C52.4 900 54.4 920 68.4 700C82.4 480 37.4 250 55.8 0Z"/></svg>
        <div class="lebar">
            <div class="kpl">
                <div>
                    <h2 id="j-kerja">Hasil kerja pilihan</h2>
                    <p>Semuanya bisa kamu buka dan coba sekarang.</p>
                </div>
                <a class="tb garis" href="{{ route('project') }}">Semua project</a>
            </div>
            <div class="karya-kisi">
                @foreach ($projects as $project)
                    <x-kartu-karya :project="$project" :besar="$loop->first" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="blok lengkung layanan" id="layanan" aria-labelledby="j-layanan">
        <div class="lebar">
            <h2 id="j-layanan">Yang bisa kubantu</h2>
            <div class="layanan-kisi">
                @foreach ($layanan as $l)
                    <a class="layanan-kartu" href="{{ route('layanan', $l->slug) }}">
                        @if ($gambar = $l->gambarUrls())
                            <x-gambar :urls="$gambar" ukuran="96px" />
                        @endif
                        <span>
                            <strong role="heading" aria-level="3">{{ $l->judul }}</strong>
                            <span>{{ $l->ringkasan }}</span>
                            @if ($l->alat)<small>{{ $l->alat }}</small>@endif
                        </span>
                        <svg class="panah" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($cerita->isNotEmpty())
        <section class="blok lengkung hangat" aria-labelledby="j-cerita">
            <div class="lebar">
                <div class="kpl">
                    <div>
                        <h2 id="j-cerita">Cerita yang kubawa tahun ini</h2>
                        <p>Mengajar di desa, belajar silat, sampai membawa robot ke IKN.</p>
                    </div>
                    <a class="tb garis" href="{{ route('galeri') }}">Lihat semua foto</a>
                </div>
            </div>
            <div class="cerita-pita">
                @include('partials.hiasan.pita-cerita')
                @include('partials.hiasan.pita-cerita-hp')
                <div class="lebar cerita-kisi">
                    @foreach ($cerita as $c)
                        <a @class(['cerita', 'utama' => $c->utama]) href="{{ route('galeri') }}#{{ $c->slug }}">
                            @if ($sampul = $c->sampulUrls())
                                <x-gambar :urls="$sampul" :ukuran="$c->utama ? '(min-width: 1024px) 440px, 100vw' : '(min-width: 1024px) 220px, 33vw'" style="object-position: center {{ $c->fokus }}%" />
                            @endif
                            <span>
                                <strong role="heading" aria-level="3">{{ $c->label }}</strong>
                                <small>{{ $c->foto_tampil_count }} foto</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="blok hangat diri">
        <div class="lebar dua">
            <div>
                <h2>{{ $teks['cerita_judul'] }}</h2>
                <p>{{ $teks['cerita_isi'] }}</p>
                @if ($teks['cerita_tautan'])
                    <a class="tb garis" href="{{ $teks['cerita_tautan'] }}" rel="noopener">Tonton ceritanya di YouTube</a>
                @endif
                <img class="diri-foto" loading="lazy" decoding="async" src="{{ Vite::asset('resources/aset/g-kamar.avif') }}" alt="Rahmat Riyadi di meja kerjanya, laptop dan catatan tempel di belakang">
            </div>
            <div>
                <h2>Pengalaman</h2>
                <ul class="daftar lipat">
                    @foreach ($pengalaman as $p)
                        <li @class(['sisa' => $loop->index >= 3])><span><strong>{{ $p->peran }}</strong><small>{{ $p->keterangan }}</small></span></li>
                    @endforeach
                </ul>
                @if ($pengalaman->count() > 3)
                    <button class="tb garis lagi" type="button" data-lagi>Lihat {{ $pengalaman->count() - 3 }} lainnya</button>
                @endif
            </div>
        </div>
    </section>

    @if ($sertifikat->isNotEmpty())
        <section class="blok lengkung langit" id="sertifikat" aria-labelledby="j-sertifikat">
            <div class="lebar dua tengah">
                <div class="tumpukan">
                    @foreach ($sertifikat->filter->gambar->take(3) as $s)
                        <x-gambar :urls="$s->gambarUrls()" ukuran="(min-width: 1024px) 360px, 70vw" :alt="'Sertifikat '.$s->nama.' dari '.$s->penerbit" />
                    @endforeach
                </div>
                <div>
                    <h2 id="j-sertifikat">Sertifikat</h2>
                    <ul class="daftar lipat">
                        @foreach ($sertifikat as $s)
                            <li @class(['sisa' => $loop->index >= 3])>
                                <span><strong>{{ $s->nama }}</strong><small>{{ $s->keterangan() }}</small></span>
                                @if ($s->tautan_cek)
                                    <a class="cek" href="{{ $s->tautan_cek }}" rel="noopener" aria-label="Periksa sertifikat {{ $s->nama }}">Periksa</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    @if ($sertifikat->count() > 3)
                        <button class="tb garis lagi" type="button" data-lagi>Lihat {{ $sertifikat->count() - 3 }} lainnya</button>
                    @endif
                    @if ($profil->linkedin)
                        <a class="tb linkedin" href="{{ rtrim($profil->linkedin, '/') }}/details/certifications/" rel="noopener">Lihat semua di LinkedIn</a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="blok lengkung awan-muda" aria-labelledby="j-tulisan">
            <div class="lebar">
                <div class="kpl">
                    <h2 id="j-tulisan">Tulisan terbaru</h2>
                    <a class="tb garis" href="{{ route('journal') }}">Semua tulisan</a>
                </div>
                <div class="tulisan-kisi">
                    @foreach ($posts as $post)
                        <x-kartu-tulisan :post="$post" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
