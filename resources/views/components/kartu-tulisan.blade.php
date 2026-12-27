@props(['post', 'judul' => 'h3', 'lebar' => false])
<a @class(['tulisan', 'panjang' => $lebar]) href="{{ route('journal.tulisan', $post->slug) }}" @if ($lebar) data-topik="{{ $post->topik }}" @endif>
    @if ($sampul = $post->sampulUrls())
        <x-gambar :urls="$sampul" :ukuran="$lebar ? '(min-width: 768px) 260px, 110px' : '112px'" />
    @endif
    <span>
        <small>{{ $post->topik }}@if ($lebar), {{ $post->tanggalTerbit() }}@endif</small>
        <strong role="heading" aria-level="{{ ltrim($judul, 'h') }}">{{ $post->judul }}</strong>
        <span>{{ $post->ringkasan }}</span>
    </span>
</a>
