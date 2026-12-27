<?php

namespace App\Filament\Komponen;

use App\Models\Photo;
use App\Models\Story;
use App\Services\TurunanGambar;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;

/** Memasukkan beberapa foto sekaligus ke satu cerita. */
class UnggahBanyakFoto
{
    public static function make(?int $ceritaId = null): Action
    {
        return Action::make('unggahBanyak')
            ->label('Unggah banyak foto')
            ->icon('heroicon-o-arrow-up-tray')
            ->schema([
                Select::make('story_id')
                    ->label('Masuk ke cerita')
                    ->options(fn () => Story::orderBy('urutan')->pluck('label', 'id'))
                    ->default($ceritaId)
                    ->required(),
                UnggahGambar::make('foto', 'galeri')
                    ->label('Foto')
                    ->multiple()
                    ->maxFiles(20)
                    ->required()
                    ->helperText('Paling banyak 20 foto sekali unggah. Caption diisi sesudahnya.'),
            ])
            ->action(function (array $data): void {
                $urutan = (int) Photo::where('story_id', $data['story_id'])->max('urutan');

                foreach ($data['foto'] as $path) {
                    Photo::create([
                        'story_id' => $data['story_id'],
                        'gambar' => TurunanGambar::basisDari($path),
                        'urutan' => ++$urutan,
                    ]);
                }

                Notification::make()->success()->title(count($data['foto']).' foto masuk')->send();
            });
    }
}
