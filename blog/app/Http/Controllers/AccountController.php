<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('account.index', [
            'title' => 'Il mio account',
            'articles' => $user->articles()->latest()->get(),
        ]);
    }
}
