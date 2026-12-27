<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        return view('galeri', [
            'cerita' => Story::with('fotoTampil')->tampil()->get()->filter(fn (Story $c): bool => $c->fotoTampil->isNotEmpty()),
        ]);
    }
}
