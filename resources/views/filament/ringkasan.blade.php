<x-filament-panels::page>
    <x-filament::section heading="Web publik">
        @if (! $siap)
            Tombol Terbitkan belum aktif. Isi <code>SITUS_REPO</code> di berkas <code>.env</code>, caranya ada di <code>docs/fitur/09-terbitkan.md</code>.
        @elseif ($adaPerubahan)
            Ada perubahan yang belum dilihat pengunjung.
            {{ $terakhir ? 'Terakhir diterbitkan '.$terakhir->locale('id')->diffForHumans().'.' : 'Belum pernah diterbitkan dari panel ini.' }}
        @else
            Web publik sudah sama dengan isi panel. Terakhir diterbitkan {{ $terakhir->locale('id')->diffForHumans() }}.
        @endif
    </x-filament::section>

    <x-filament::section heading="Perlu dilihat">
        <ul style="display: grid; gap: .75rem">
            @foreach ($sertifikat as $s)
                <li>Sertifikat <strong>{{ $s->nama }}</strong> {{ $s->berlaku_sampai->isPast() ? 'sudah habis' : 'habis' }} {{ $s->berlaku_sampai->locale('id')->translatedFormat('j F Y') }}.
                    <x-filament::link :href="App\Filament\Resources\Certificates\CertificateResource::getUrl()">Buka sertifikat</x-filament::link></li>
            @endforeach
            @foreach ($terjadwal as $t)
                <li>Tulisan <strong>{{ $t->judul }}</strong> terbit otomatis {{ $t->terbit_pada->locale('id')->translatedFormat('j F Y, H.i') }}.</li>
            @endforeach
            @foreach ($draf as $d)
                <li>Draf <x-filament::link :href="App\Filament\Resources\Posts\PostResource::getUrl('edit', ['record' => $d])">{{ $d->judul }}</x-filament::link></li>
            @endforeach
            @if ($fotoTanpaCaption)
                <li>{{ $fotoTanpaCaption }} foto belum punya caption.
                    <x-filament::link :href="App\Filament\Resources\Photos\PhotoResource::getUrl()">Buka foto</x-filament::link></li>
            @endif
            @if ($tanpaWhatsapp)
                <li>Nomor WhatsApp kosong, jadi tombolnya belum muncul di web.
                    <x-filament::link :href="App\Filament\Pages\Beranda::getUrl()">Isi nomornya</x-filament::link></li>
            @endif
            @if ($sertifikat->isEmpty() && $terjadwal->isEmpty() && $draf->isEmpty() && ! $fotoTanpaCaption && ! $tanpaWhatsapp)
                <li>Tidak ada yang tertunda.</li>
            @endif
        </ul>
    </x-filament::section>

    <x-filament::section heading="Yang tampil di web">
        <dl style="display: grid; grid-template-columns: repeat(auto-fit, minmax(8rem, 1fr)); gap: 1rem">
            @foreach ($jumlah as $nama => $angka)
                <div><dt>{{ $nama }}</dt><dd style="font-size: 1.75rem; font-weight: 700">{{ $angka }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
</x-filament-panels::page>
