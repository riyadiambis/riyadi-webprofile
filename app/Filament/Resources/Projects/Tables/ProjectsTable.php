<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Models\Project;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('')
                    ->disk('public')
                    ->limit(3)
                    ->stacked(),
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtok(Project::KATEGORI[$state] ?? $state, '(')),
                TextColumn::make('tahun')
                    ->sortable(),
                ToggleColumn::make('dipin')
                    ->label('Di beranda'),
                ToggleColumn::make('tampil'),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->options(Project::KATEGORI),
                TernaryFilter::make('dipin')
                    ->label('Dipin di beranda'),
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
