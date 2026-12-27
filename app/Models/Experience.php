<?php

namespace App\Models;

use App\Models\Concerns\Berurutan;
use Illuminate\Database\Eloquent\Model;

/** Satu baris pengalaman di beranda. */
class Experience extends Model
{
    use Berurutan;

    protected $fillable = ['peran', 'keterangan', 'tampil', 'urutan'];

    protected function casts(): array
    {
        return ['tampil' => 'boolean'];
    }
}
