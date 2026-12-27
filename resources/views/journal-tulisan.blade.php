@php($bagian = 'journal')
@extends('layouts.publik', [
    'judul' => $post->judul.' | Rahmat Riyadi',
    'deskripsi' => $post->ringkasan,
    'kanonik' => route('journal.tulisan', $post->slug),
    'jenis' => 'article',
    'ogGambar' => $post->sampulUrls()['sedang'] ?? null,
])

@section('atas')
    <header class="kepala k-malam kepala-tulisan">
        <a class="logo logo-hp" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
        <div class="lebar kepala-isi">
            <p>{{ $post->topik }}, <time datetime="{{ $post->terbit_pada->toDateString() }}">{{ $post->tanggalTerbit() }}</time></p>
            <h1>{{ $post->judul }}</h1>
        </div>
    </header>
@endsection

@section('isi')
    <div @class(['kertas', 'bersampul' => $post->cover])>
        @if ($sampul = $post->sampulUrls())
            <x-gambar class="sampul" :urls="$sampul" ukuran="(min-width: 1024px) 900px, 94vw" penuh loading="eager" fetchpriority="high" />
        @endif
        <article class="prosa">
            {!! $konten !!}
        </article>
        <div class="deret prosa-kaki">
            @if ($post->tautan_project)
                <a class="tb kuning" href="{{ $post->tautan_project }}" rel="noopener">{{ $post->label_tautan ?: 'Buka project' }}</a>
            @endif
            <a class="tb garis" href="{{ route('journal') }}">Tulisan lain</a>
        </div>
    </div>
@endsection

@section('akhir')
    @include('partials.pembesar')
@endsection
