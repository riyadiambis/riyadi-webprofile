<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\RendererKonten;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function tampil(string $slug, RendererKonten $renderer): View
    {
        $layanan = Service::where('tampil', true)->where('slug', $slug)->firstOrFail();

        return view('layanan', [
            'layanan' => $layanan,
            'isi' => $renderer->render((string) $layanan->isi),
            'contoh' => $layanan->projects()->with('post')->tampil()->where('kategori', '!=', 'lainnya')->get(),
        ]);
    }
}
