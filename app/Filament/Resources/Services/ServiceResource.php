<?php

namespace App\Filament\Resources\Services;

use App\Filament\Komponen\UnggahGambar;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Jualan';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'layanan';

    protected static ?string $pluralModelLabel = 'Layanan';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')
                            ->label('Alamat halaman')
                            ->required()
                            ->maxLength(80)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Dipakai di tautan: /layanan/alamat-ini.'),
                        Textarea::make('ringkasan')
                            ->required()
                            ->maxLength(255)
                            ->rows(2)
                            ->columnSpanFull()
                            ->helperText('Satu kalimat, tampil di kartu beranda.'),
                        TextInput::make('alat')
                            ->maxLength(255)
                            ->placeholder('Contoh: Laravel, Flutter'),
                        TextInput::make('harga')
                            ->maxLength(255)
                            ->placeholder('Contoh: Mulai Rp1.500.000')
                            ->helperText('Kosongkan kalau belum mau ditampilkan.'),
                        UnggahGambar::make('gambar', 'layanan')
                            ->columnSpanFull(),
                        Toggle::make('tampil')
                            ->default(true),
                    ])
                    ->columns(2),
                Section::make('Isi halaman')
                    ->description('Contoh hasil kerja diambil otomatis dari project yang ditautkan ke layanan ini.')
                    ->schema([
                        RichEditor::make('isi')
                            ->hiddenLabel()
                            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList', 'blockquote'], ['undo', 'redo']])
                            ->extraInputAttributes(['style' => 'min-height: 20rem']),
                    ]),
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
                TextColumn::make('judul')
                    ->weight('semibold')
                    ->description(fn (Service $record): string => $record->ringkasan)
                    ->wrap(),
                TextColumn::make('harga')
                    ->placeholder('belum diisi'),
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
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
