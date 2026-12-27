<?php

namespace App\Filament\Pages;

use App\Models\Certificate;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteText;
use App\Models\Story;
use App\Services\TerbitkanSitus;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * Halaman pertama setelah login: apa yang perlu dikerjakan, dan tombol
 * untuk mengirim perubahan ke web publik.
 */
class Ringkasan extends Page
{
    protected string $view = 'filament.ringkasan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $title = 'Ringkasan';

    protected static ?int $navigationSort = -2;

    public static function getRoutePath(Panel $panel): string
    {
        return '/';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pratinjau')
                ->label('Lihat pratinjau')
                ->color('gray')
                ->url(route('beranda'), shouldOpenInNewTab: true),
            Action::make('terbitkan')
                ->label('Terbitkan ke web publik')
                ->icon('heroicon-o-rocket-launch')
                ->disabled(! app(TerbitkanSitus::class)->siap())
                ->requiresConfirmation()
                ->modalHeading('Terbitkan sekarang?')
                ->modalDescription('Semua isi yang berstatus tampil atau terbit akan bisa dilihat siapa saja. Biasanya muncul dalam satu sampai dua menit.')
                ->modalSubmitActionLabel('Terbitkan')
                ->action(function (TerbitkanSitus $penerbit): void {
                    set_time_limit(300);

                    try {
                        $berubah = $penerbit->jalankan();
                    } catch (RuntimeException $e) {
                        Notification::make()->danger()->persistent()->title('Gagal menerbitkan')->body($e->getMessage())->send();

                        return;
                    }

                    Notification::make()->success()->title($berubah ? 'Terkirim ke web publik' : 'Tidak ada yang berubah')->send();
                }),
        ];
    }

    protected function getViewData(): array
    {
        $penerbit = app(TerbitkanSitus::class);
        $terakhir = $penerbit->terakhir();
        $diubah = $this->terakhirDiubah();

        return [
            'siap' => $penerbit->siap(),
            'terakhir' => $terakhir,
            'adaPerubahan' => $diubah && (! $terakhir || $diubah->gt($terakhir)),
            'draf' => Post::where('status', 'draf')->latest('updated_at')->limit(5)->get(),
            'terjadwal' => Post::where('status', 'terbit')->where('terbit_pada', '>', now())->orderBy('terbit_pada')->get(),
            'sertifikat' => Certificate::hampirHabis()->where('tampil', true)->orderBy('berlaku_sampai')->get(),
            'fotoTanpaCaption' => Photo::where('tampil', true)->whereNull('caption')->count(),
            'tanpaWhatsapp' => blank(Profile::ambil()->whatsapp),
            'jumlah' => [
                'Layanan' => Service::where('tampil', true)->count(),
                'Project' => Project::where('tampil', true)->count(),
                'Tulisan terbit' => Post::terbit()->count(),
                'Foto' => Photo::where('tampil', true)->whereNotNull('story_id')->count(),
            ],
        ];
    }

    private function terakhirDiubah(): ?Carbon
    {
        $terbaru = collect([Service::class, Project::class, Post::class, Story::class, Photo::class, Certificate::class, Profile::class, SiteText::class])
            ->map(fn (string $model) => $model::max('updated_at'))
            ->max();

        return $terbaru ? Carbon::parse($terbaru) : null;
    }
}
