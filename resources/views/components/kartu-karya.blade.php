@props(['project', 'besar' => false, 'judul' => 'h3'])
@php($tujuan = $project->tujuan())
<{{ $tujuan ? 'a' : 'div' }} @if ($tujuan) href="{{ $tujuan }}" rel="noopener" @endif @class(['karya', "b-{$project->bentuk}", "w-{$project->warna}", 'gelap' => $project->gelap(), 'besar' => $besar])>
    <span class="karya-teks">
        <strong role="heading" aria-level="{{ ltrim($judul, 'h') }}">{{ $project->nama }}</strong>
        <span>{{ $project->ringkasan }}</span>
        @if ($tujuan)
            <em>{{ $project->labelTombol() }}</em>
        @endif
    </span>
    @if ($gambar = $project->gambarUrls()[0] ?? null)
        <span class="karya-gambar"><x-gambar :urls="$gambar" :ukuran="$besar ? '(min-width: 1024px) 560px, (min-width: 640px) 60vw, 50vw' : '(min-width: 1024px) 280px, 50vw'" /></span>
    @endif
</{{ $tujuan ? 'a' : 'div' }}>
