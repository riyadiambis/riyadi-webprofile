@php($bagian = 'galeri')
@extends('layouts.publik', [ 'judul' => 'Galeri | Rahmat Riyadi', 'deskripsi' => 'Foto-foto yang ingin kuingat, dari mengajar di desa sampai membawa robot ke IKN.', 'kanonik' => route('galeri')])

@section('atas')
    @include('partials.kepala-halaman', ['warna' => 'k-langit', 'judulHalaman' => 'Galeri', 'pengantar' => 'Cerita yang ingin kuingat, dari desa sampai IKN. Klik fotonya untuk memperbesar.'])
@endsection

@section('isi')
    <div class="galeri">
        <nav class="bab" aria-label="Cerita" data-bab>
            <div class="lebar">
                @foreach ($cerita as $c)
                    <a class="chip" href="#{{ $c->slug }}">{{ $c->label }}</a>
                @endforeach
            </div>
        </nav>
        @foreach ($cerita as $c)
            <section class="bagian" id="{{ $c->slug }}" aria-labelledby="j-{{ $c->slug }}">
                <div class="lebar">
                    <div class="bagian-kepala">
                        <h2 id="j-{{ $c->slug }}">{{ $c->judul }}</h2>
                        <p>{{ $c->isi }}</p>
                    </div>
                    <div class="foto-kisi lipat" data-foto-kisi>
                        @foreach ($c->fotoTampil as $foto)
                            @php($urls = $foto->gambarUrls())
                            <button type="button" @class(['foto', 'sisa' => $loop->index >= 5]) data-perbesar="{{ $urls['penuh'] }}" data-keterangan="{{ $foto->caption }}" aria-label="Perbesar: {{ $foto->caption ?: 'foto '.$loop->iteration }}" style="--r: {{ $foto->rasio() }}">
                                <x-gambar :urls="$urls" ukuran="(min-width: 768px) 320px, 50vw" />
                                @if ($foto->caption)<span aria-hidden="true">{{ $foto->caption }}</span>@endif
                            </button>
                        @endforeach
                    </div>
                    @if ($c->fotoTampil->count() > 5)
                        <button class="tb garis lagi" type="button" data-lagi>Lihat semua {{ $c->fotoTampil->count() }} foto</button>
                    @endif
                </div>
            </section>
        @endforeach
    </div>
@endsection

@section('akhir')
    @include('partials.pembesar')
@endsection
