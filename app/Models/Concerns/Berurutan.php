<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Urutan manual dan saklar tampil, dipakai semua isi yang bisa digeser di panel. */
trait Berurutan
{
    protected static function bootBerurutan(): void
    {
        // Isi baru masuk paling belakang, bukan menyalip ke depan.
        static::creating(function (self $model): void {
            if (blank($model->urutan)) {
                $model->urutan = (int) static::max('urutan') + 1;
            }
        });
    }

    public function scopeTampil(Builder $query): Builder
    {
        return $query->where('tampil', true)->orderBy('urutan')->orderBy('id');
    }
}
