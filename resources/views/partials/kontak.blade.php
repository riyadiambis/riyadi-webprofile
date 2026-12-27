{{-- Tombol kontak. WhatsApp hanya muncul kalau nomornya diisi di panel. --}}
<div class="deret">
    @if ($wa = $profil->tautanWhatsapp($pesan ?? 'Halo Riyadi, aku mau diskusi soal project.'))
        <a class="tb merah" href="{{ $wa }}" rel="noopener">Chat WhatsApp</a>
        <a class="tb garis" href="{{ $profil->tautanEmail($subjek ?? 'Diskusi project') }}">Kirim email</a>
    @elseif ($profil->email)
        <a class="tb merah" href="{{ $profil->tautanEmail($subjek ?? 'Diskusi project') }}">Kirim email</a>
    @endif
    @if ($profil->email)
        <button class="tb garis" type="button" data-salin="{{ $profil->email }}">Salin alamat email</button>
    @endif
</div>
