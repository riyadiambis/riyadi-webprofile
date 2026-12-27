<?php

namespace App\Filament\Resources\Photos\Pages;

use App\Filament\Komponen\UnggahBanyakFoto;
use App\Filament\Resources\Photos\PhotoResource;
use Filament\Resources\Pages\ListRecords;

class ListPhotos extends ListRecords
{
    protected static string $resource = PhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            UnggahBanyakFoto::make(),
        ];
    }
}
