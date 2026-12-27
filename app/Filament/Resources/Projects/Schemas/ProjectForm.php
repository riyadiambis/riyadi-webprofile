<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Project;
use App\Services\PipelineGambar;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        /*
         | Satu kolom eksplisit di akar: keempat Section ditumpuk selebar
         | penuh. Sebelumnya menumpang default Filament, jadi Section
         | berpasangan dua kolom dan tingginya tidak pernah sejajar —
         | sisi kanan menyisakan ruang kosong panjang. Bagian Gambar
         | ikut mendapat lebar penuh karena itu yang paling sering
         | dipakai.
         */
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),
                        /*
                         | Batas tahun yang masuk akal, diminta pemilik:
                         | 2000 sampai tahun berjalan ditambah satu (satu
                         | tahun ke depan supaya project yang dijadwalkan
                         | tetap bisa dicatat). Batas atasnya dihitung per
                         | permintaan, jadi ikut bergeser sendiri tiap
                         | pergantian tahun tanpa perlu disunting.
                         | Kolomnya tetap string, tidak ada migrasi baru.
                         */
                        TextInput::make('tahun')
                            ->required()
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(now()->year + 1)
                            ->maxLength(4)
                            ->helperText('Antara 2000 dan '.(now()->year + 1).'.'),
                    ])
                    ->columns(3),

                Section::make('Ringkasan')
                    ->schema([
                        TextInput::make('ringkasan')
                            ->hiddenLabel()
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('alat')
                            ->label('Alat dan hasil')
                            ->maxLength(255)
                            ->placeholder('Contoh: Python, K-Means')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Tampilan kartu')
                    ->schema([
                        Select::make('kategori')
                            ->label('Bagian halaman')
                            ->options(Project::KATEGORI)
                            ->default('karya')
                            ->selectablePlaceholder(false)
                            ->required()
                            ->live(),
                        Select::make('bentuk')
                            ->label('Bingkai gambar')
                            ->options(Project::BENTUK)
                            ->default('layar')
                            ->selectablePlaceholder(false)
                            ->required(),
                        Select::make('warna')
                            ->options(Project::WARNA)
                            ->default('lavender')
                            ->selectablePlaceholder(false)
                            ->required(),
                    ])
                    ->columns(3),

                Section::make('Gambar')
                    ->description('Gambar pertama yang tampil di kartu. Wajib, kecuali untuk daftar GitHub.')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->required(fn (Get $get): bool => $get('kategori') !== 'lainnya')
                            ->disk('public')
                            ->maxSize(config('media.batas_unggah_kb'))
                            ->saveUploadedFileUsing(function (TemporaryUploadedFile $file): string {
                                return app(PipelineGambar::class)->proses($file, 'project')['thumb'];
                            })
                            ->columnSpanFull(),
                    ]),

                Section::make('Penautan dan publikasi')
                    ->schema([
                        TextInput::make('tautan')
                            ->label('Tautan project')
                            ->url()
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->helperText('Kalau kosong, kartu menuju tulisan tertaut.'),
                        TextInput::make('label_tombol')
                            ->maxLength(30)
                            ->placeholder('Contoh: Coba, Buka petanya'),
                        Select::make('service_id')
                            ->label('Contoh hasil untuk layanan')
                            ->relationship('service', 'judul'),
                        Select::make('post_id')
                            ->label('Tulisan tertaut')
                            ->relationship('post', 'judul')
                            ->searchable()
                            ->nullable()
                            ->helperText('Baru bisa diklik setelah tulisannya terbit.'),
                        Toggle::make('dipin')
                            ->label('Tampilkan di beranda')
                            ->default(false),
                        Toggle::make('tampil')
                            ->label('Tampil di web')
                            ->default(true),
                    ])
                    ->columns(3),
            ]);
    }
}
