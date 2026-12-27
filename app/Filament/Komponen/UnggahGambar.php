<?php

namespace App\Filament\Komponen;

use App\Services\PipelineGambar;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/** Kolom unggah gambar yang selalu lewat PipelineGambar (tiga ukuran WebP). */
class UnggahGambar
{
    public static function make(string $nama, string $direktori): FileUpload
    {
        return FileUpload::make($nama)
            ->label('Gambar')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif'])
            ->disk('public')
            ->maxSize(config('media.batas_unggah_kb'))
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => app(PipelineGambar::class)->proses($file, $direktori)['thumb']);
    }
}
