<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente <x-app-layout>, usado por las vistas Tailwind que genera
 * ibex/crud-generator. Renderiza resources/views/layouts/app.blade.php.
 */
class AppLayout extends Component
{
    public function render(): View
    {
        return view('layouts.app');
    }
}
