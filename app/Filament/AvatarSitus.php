<?php

namespace App\Filament;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/** Ikon situs sendiri, supaya nama admin tidak dikirim ke ui-avatars.com. */
class AvatarSitus implements AvatarProvider
{
    public function get(Model|Authenticatable $record): string
    {
        return '/ikon.svg';
    }
}
