<?php

namespace App\Filament\Pages;

use App\Filament\Komponen\UnggahGambar;
use App\Models\Profile;
use App\Models\SiteText;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;

/**
 * Satu-satunya halaman untuk teks beranda, foto hero, dan kontak.
 * Tidak boleh ada menu kedua untuk isi yang sama.
 *
 * Menyimpan ke dua tabel sekali simpan: `profiles` (satu baris) dan
 * `site_texts` (satu baris per kunci), lihat docs/keputusan.md.
 */
class Beranda extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    /** @var array<int, string> */
    private const KOLOM_PROFIL = ['foto', 'email', 'whatsapp', 'linkedin', 'github', 'tiktok', 'instagram', 'youtube'];

    protected static ?string $slug = 'beranda';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $title = 'Beranda';

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?int $navigationSort = -1;

    /**
     * @var array<string, mixed>
     */
    public ?array $data = [];

    /**
     * Membungkus form dengan tombol Simpan di kakinya, pola yang sama
     * dipakai halaman Edit bawaan Filament. Halaman ini memakai view
     * bawaan Filament, jadi tidak ada Blade kustom yang perlu dirawat.
     */
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())->key('form-actions'),
                    ]),
            ]);
    }

    public function mount(): void
    {
        $this->form->fill([
            ...Profile::ambil()->only(self::KOLOM_PROFIL),
            ...SiteText::semua(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Section::make('Bagian atas')
                    ->schema([
                        TextInput::make('jabatan')
                            ->required()
                            ->maxLength(60),
                        Textarea::make('perkenalan')
                            ->required()
                            ->maxLength(220)
                            ->rows(3),
                        UnggahGambar::make('foto', 'profil')
                            ->label('Foto diri')
                            ->helperText('PNG atau WebP tanpa latar, tegak. Kosongkan untuk memakai foto memegang laptop.'),
                    ]),

                Section::make('Kontak dan tautan')
                    ->description('Yang dikosongkan tidak muncul di web.')
                    ->schema([
                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->regex('/^(\+?62|0)8[0-9\s-]{7,14}$/')
                            ->placeholder('08xx')
                            ->helperText('Nomor ini bisa dilihat semua pengunjung.'),
                        TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                        TextInput::make('linkedin')->label('LinkedIn')->url()->maxLength(255),
                        TextInput::make('github')->label('GitHub')->url()->maxLength(255),
                        TextInput::make('instagram')->label('Instagram')->url()->maxLength(255),
                        TextInput::make('youtube')->label('YouTube')->url()->maxLength(255),
                        TextInput::make('tiktok')->label('TikTok')->url()->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Cerita pribadi')
                    ->schema([
                        TextInput::make('cerita_judul')->label('Judul')->required()->maxLength(120),
                        Textarea::make('cerita_isi')->label('Isi')->required()->maxLength(500)->rows(4),
                        TextInput::make('cerita_tautan')->label('Tautan video')->url()->maxLength(255),
                    ]),

                Section::make('Ajakan di bagian bawah')
                    ->schema([
                        TextInput::make('penutup_judul')->label('Judul')->required()->maxLength(60),
                        Textarea::make('penutup')->label('Kalimat ajakan')->required()->maxLength(200)->rows(2),
                    ]),

                Section::make('Tampilan di Google')
                    ->schema([
                        Textarea::make('seo_deskripsi')->label('Deskripsi singkat')->required()->maxLength(160)->rows(2)
                            ->helperText('Paling banyak 160 huruf.'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Profile::ambil()->update(array_map(fn ($nilai) => $nilai ?: null, Arr::only($data, self::KOLOM_PROFIL)));

        foreach (array_keys(SiteText::BAWAAN) as $kunci) {
            SiteText::updateOrCreate(['kunci' => $kunci], ['nilai_id' => (string) $data[$kunci]]);
        }

        Notification::make()->success()->title('Beranda tersimpan')->send();
    }

    /**
     * @return array<Action>
     */
    public function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan')
                ->submit('save'),
        ];
    }
}
