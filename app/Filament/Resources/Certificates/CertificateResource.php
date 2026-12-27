<?php

namespace App\Filament\Resources\Certificates;

use App\Filament\Komponen\UnggahGambar;
use App\Filament\Resources\Certificates\Pages\ManageCertificates;
use App\Models\Certificate;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class CertificateResource extends Resource
{
    protected static ?string $model = Certificate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static string|UnitEnum|null $navigationGroup = 'Profil';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'sertifikat';

    protected static ?string $pluralModelLabel = 'Sertifikat';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('penerbit')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('terbit_pada')
                    ->label('Tanggal terbit')
                    ->helperText('Yang tampil di web hanya bulan dan tahunnya.'),
                DatePicker::make('berlaku_sampai')
                    ->after('terbit_pada')
                    ->helperText('Kosongkan kalau berlaku seterusnya.'),
                TextInput::make('tautan_cek')
                    ->label('Tautan pemeriksaan')
                    ->url()
                    ->maxLength(255),
                UnggahGambar::make('gambar', 'sertifikat')
                    ->helperText('Tiga sertifikat bergambar yang paling atas tampil sebagai tumpukan di beranda.'),
                Toggle::make('tampil')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('')
                    ->disk('public'),
                TextColumn::make('nama')
                    ->weight('semibold')
                    ->description(fn (Certificate $record): string => $record->penerbit)
                    ->wrap(),
                TextColumn::make('berlaku_sampai')
                    ->date('d M Y')
                    ->placeholder('seterusnya')
                    ->badge()
                    ->color(fn (Certificate $record): string => $record->berlaku_sampai?->lte(now()->addDays(60)) ? 'danger' : 'gray'),
                ToggleColumn::make('tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCertificates::route('/'),
        ];
    }
}
