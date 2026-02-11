<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ReviewerController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->is_reviewer) {
                abort(403);
            }

            return $next($request);
        });
    }

    public function dashboard()
    {
        $pendingArticles = Article::with('user')
            ->where('approved', false)
            ->latest()
            ->get();

        return view('reviewer.dashboard', [
            'title' => 'Revisione articoli',
            'pendingArticles' => $pendingArticles,
        ]);
    }
}