<?php

namespace App\Filament\Resources\Stories\RelationManagers;

use App\Filament\Komponen\UnggahBanyakFoto;
use App\Models\Photo;
use Filament\Actions\DeleteAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/** Foto milik satu cerita: seret untuk mengurutkan, caption diketik langsung. */
class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    protected static ?string $title = 'Foto di cerita ini';

    protected static ?string $modelLabel = 'foto';

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('')
                    ->imageSize(72)
                    ->disk('public')
                    ->state(fn (Photo $record): string => $record->gambar.'/thumb.webp'),
                TextInputColumn::make('caption')
                    ->rules(['nullable', 'max:255']),
                ToggleColumn::make('tampil'),
            ])
            ->headerActions([
                UnggahBanyakFoto::make($this->getOwnerRecord()->getKey()),
            ])
            ->recordActions([
                DeleteAction::make(),
            ]);
    }
}
