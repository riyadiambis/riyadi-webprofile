@php($bagian = null)
@extends('layouts.publik', ['judul' => 'Halaman tidak ada | Rahmat Riyadi', 'deskripsi' => 'Halaman yang kamu cari tidak ada.'])

@section('atas')
    <header class="kepala k-malam">
        <a class="logo logo-hp" href="{{ route('beranda') }}" aria-label="Riyadi, ke beranda">riyadi<i>.</i></a>
        <div class="lebar kepala-isi">
            <h1>Pulaunya tidak ada di sini</h1>
            <p>Alamatnya mungkin salah atau halamannya sudah pindah.</p>
            <div class="deret"><a class="tb kuning" href="{{ route('beranda') }}">Kembali ke beranda</a></div>
        </div>
        @include('partials.hiasan.awan')
    </header>
@endsection
