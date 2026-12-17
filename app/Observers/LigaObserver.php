<?php

namespace App\Observers;

use App\Models\Liga;
use Illuminate\Support\Str;

class LigaObserver
{
    public function creating(Liga $liga): void
    {
        if (blank($liga->slug)) {
            $liga->slug = Str::slug($liga->nombre);
        }
    }
}
