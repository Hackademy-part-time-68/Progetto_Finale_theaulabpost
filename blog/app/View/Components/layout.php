<?php

namespace App\View\Components;

use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Layout extends Component
{
    public $title;
    public $publishedNotifications;

    /**
     * Create a new component instance.
     */
    public function __construct($title = '')
    {
        $this->title = $title;
        $this->publishedNotifications = collect();

        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $query = $user->articles()
                ->where('approved', true)
                ->whereNull('published_notified_at');

            $this->publishedNotifications = $query->get();

            if ($this->publishedNotifications->isNotEmpty()) {
                $query->update(['published_notified_at' => now()]);
            }
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout');
    }
}
