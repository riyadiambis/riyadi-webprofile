<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('project', ['projects' => Project::with('post')->tampil()->get()->groupBy('kategori')]);
    }
}
