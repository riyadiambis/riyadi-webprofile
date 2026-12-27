@php($bagian = 'project')
@extends('layouts.publik', [ 'judul' => 'Project | Rahmat Riyadi', 'deskripsi' => 'Project buatan Rahmat Riyadi, dari riset satelit sampai game untuk murid les.', 'kanonik' => route('project')])

@section('atas')
    @include('partials.kepala-halaman', ['warna' => 'k-ungu', 'judulHalaman' => 'Project', 'pengantar' => 'Hal yang kubuat, dari riset satelit sampai game untuk murid les.'])
@endsection

@section('isi')
    <div class="lebar halaman">
        @if ($karya = $projects->get('karya'))
            <div class="karya-kisi">
                @foreach ($karya as $project)
                    <x-kartu-karya :project="$project" :besar="$loop->first" judul="h2" />
                @endforeach
            </div>
        @endif

        @if ($riset = $projects->get('riset'))
            <div class="sub">
                <h2>Riset dan data</h2>
                <p>Dikerjakan sendiri, bersama tim, atau bersama dosen.</p>
            </div>
            @foreach ($riset as $project)
                <article @class(['riset', "w-{$project->warna}", 'gelap' => $project->gelap()])>
                    @if ($gambar = $project->gambarUrls()[0] ?? null)
                        <x-gambar :urls="$gambar" ukuran="(min-width: 768px) 380px, 120px" />
                    @endif
                    <div>
                        <h3>{{ $project->nama }}</h3>
                        <p>{{ $project->ringkasan }}</p>
                        @if ($project->alat)<p class="alat">{{ $project->alat }}</p>@endif
                        @if ($tujuan = $project->tujuan())
                            <a class="tb putih" href="{{ $tujuan }}" rel="noopener" aria-label="{{ $project->labelTombol() }}: {{ $project->nama }}">{{ $project->labelTombol() }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        @endif

        @if ($lainnya = $projects->get('lainnya'))
            <div class="sub">
                <h2>Yang lain di GitHub</h2>
                <p>Klik namanya untuk melihat kodenya.</p>
            </div>
            <ul class="repo">
                @foreach ($lainnya as $project)
                    <li><a href="{{ $project->tujuan() }}" rel="noopener"><strong>{{ $project->nama }}</strong><span>{{ $project->ringkasan }}</span></a></li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
