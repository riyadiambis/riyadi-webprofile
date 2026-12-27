@php($bagian = 'journal')
@extends('layouts.publik', [ 'judul' => 'Journal | Rahmat Riyadi', 'deskripsi' => 'Catatan riset, cerita mengajar, dan hal yang kupelajari di jalan.', 'kanonik' => route('journal')])

@section('atas')
    @include('partials.kepala-halaman', ['warna' => 'k-senja', 'judulHalaman' => 'Journal', 'pengantar' => 'Catatan riset, cerita mengajar, dan hal yang kupelajari di jalan.'])
@endsection

@section('isi')
    <div class="lebar halaman sempit">
        @if ($topik->count() > 1)
            <div class="saring" role="group" aria-label="Saring menurut topik">
                <button class="chip" type="button" data-saring="" aria-pressed="true">Semua</button>
                @foreach ($topik as $t)
                    <button class="chip" type="button" data-saring="{{ $t }}" aria-pressed="false">{{ $t }}</button>
                @endforeach
            </div>
        @endif
        @forelse ($posts as $post)
            <x-kartu-tulisan :post="$post" judul="h2" lebar />
        @empty
            <p>Belum ada tulisan.</p>
        @endforelse
    </div>
@endsection
