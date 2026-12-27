<?php

namespace App\Filament\Resources\Photos\Tables;

use App\Models\Photo;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PhotosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('')
                    ->size(72)
                    ->disk('public')
                    ->state(fn (Photo $record): string => $record->gambar.'/thumb.webp'),
                TextColumn::make('caption')
                    ->placeholder('tanpa caption')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('diambil_pada')
                    ->date('d M Y')
                    ->placeholder('belum diisi')
                    ->sortable(),
                TextColumn::make('story.label')
                    ->label('Cerita')
                    ->placeholder('belum masuk cerita'),
                ToggleColumn::make('tampil'),
            ])
            ->filters([
                SelectFilter::make('story')
                    ->label('Cerita')
                    ->relationship('story', 'label'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
