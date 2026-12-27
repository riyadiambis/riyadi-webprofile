<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Story;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        return view('beranda', [
            'projects' => Project::with('post')->tampil()->where('dipin', true)->where('kategori', 'karya')->limit(5)->get(),
            'layanan' => Service::tampil()->get(),
            'cerita' => Story::with('fotoTampil')->withCount('fotoTampil')->tampil()->get(),
            'pengalaman' => Experience::tampil()->get(),
            'sertifikat' => Certificate::tampil()->get(),
            'posts' => Post::terbit()->where('dipin', true)->latest('terbit_pada')->limit(3)->get(),
        ]);
    }
}
