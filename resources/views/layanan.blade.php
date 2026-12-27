@php($bagian = 'layanan')
@extends('layouts.publik', [ 'judul' => $layanan->judul.' | Rahmat Riyadi', 'deskripsi' => $layanan->ringkasan, 'kanonik' => route('layanan', $layanan->slug)])

@section('atas')
    @include('partials.kepala-halaman', ['warna' => 'k-ungu', 'judulHalaman' => $layanan->judul, 'pengantar' => $layanan->ringkasan])
@endsection

@section('isi')
    <div class="lebar halaman">
        <div class="layanan-detail">
            <div class="prosa">
                {!! $isi !!}
            </div>
            <aside class="ajakan">
                @if ($layanan->harga)
                    <h2>Biaya</h2>
                    <p>{{ $layanan->harga }}</p>
                @endif
                @if ($layanan->alat)
                    <h2>Alat yang kupakai</h2>
                    <p>{{ $layanan->alat }}</p>
                @endif
                <h2>Tanya dulu juga boleh</h2>
                @include('partials.kontak', ['subjek' => 'Tanya soal '.$layanan->judul, 'pesan' => "Halo Riyadi, aku mau tanya soal {$layanan->judul}."])
            </aside>
        </div>

        @if ($contoh->isNotEmpty())
            <div class="sub"><h2>Contoh hasil</h2></div>
            <div class="karya-kisi">
                @foreach ($contoh as $project)
                    <x-kartu-karya :project="$project" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
