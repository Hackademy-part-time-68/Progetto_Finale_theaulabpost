<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class WriterController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->is_writer) {
                abort(403);
            }

            return $next($request);
        });
    }

    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('writer.dashboard', [
            'title' => 'Dashboard Writer',
            'articles' => $user->articles()->latest()->get(),
        ]);
    }
}