<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AnonimoNavbar extends Component
{
    public $links;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->links = [
            ['route' => 'welcome', 'label' => 'Home'],
            ['route' => 'chi_siamo', 'label' => 'Chi Siamo'],
            ['route' => 'articoli.index', 'label' => 'Articoli'],
            ['route' => 'contacts', 'label' => 'Contatti'],
            ['route' => 'register', 'label' => 'Registrati'],
            ['route' => 'login', 'label' => 'Login'],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.anonimo-navbar');
    }
}
