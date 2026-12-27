<?php

namespace App\Filament\Resources\Stories;

use App\Filament\Komponen\UnggahGambar;
use App\Filament\Resources\Stories\Pages\CreateStory;
use App\Filament\Resources\Stories\Pages\EditStory;
use App\Filament\Resources\Stories\Pages\ListStories;
use App\Filament\Resources\Stories\RelationManagers\PhotosRelationManager;
use App\Models\Story;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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

class StoryResource extends Resource
{
    protected static ?string $model = Story::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Cerita';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'cerita';

    protected static ?string $pluralModelLabel = 'Cerita galeri';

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
                        TextInput::make('label')
                            ->label('Nama pendek')
                            ->required()
                            ->maxLength(60)
                            ->helperText('Tampil di kartu beranda dan tombol galeri.'),
                        TextInput::make('slug')
                            ->label('Alamat halaman')
                            ->required()
                            ->maxLength(80)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Dipakai di tautan: /galeri#alamat-ini.'),
                        TextInput::make('fokus')
                            ->label('Titik fokus sampul (%)')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(50)
                            ->required()
                            ->helperText('0 menampilkan bagian atas foto, 100 bagian bawah.'),
                        Textarea::make('isi')
                            ->label('Pengantar')
                            ->rows(3)
                            ->columnSpanFull(),
                        UnggahGambar::make('sampul', 'cerita')
                            ->label('Sampul')
                            ->helperText('Kosongkan untuk memakai foto pertama.')
                            ->columnSpanFull(),
                        Toggle::make('utama')
                            ->label('Kartu besar di beranda')
                            ->helperText('Cukup nyalakan di satu cerita.'),
                        Toggle::make('tampil')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('sampul')
                    ->label('')
                    ->disk('public')
                    ->state(fn (Story $record): ?string => $record->sampul ?? ($record->photos->first() ? $record->photos->first()->gambar.'/thumb.webp' : null)),
                TextColumn::make('label')
                    ->label('Cerita')
                    ->weight('semibold')
                    ->description(fn (Story $record): string => $record->judul),
                TextColumn::make('photos_count')
                    ->label('Foto')
                    ->counts('photos'),
                ToggleColumn::make('tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [PhotosRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStories::route('/'),
            'create' => CreateStory::route('/create'),
            'edit' => EditStory::route('/{record}/edit'),
        ];
    }
}
