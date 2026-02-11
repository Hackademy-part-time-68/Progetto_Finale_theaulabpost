<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        Report::create($validated);
        
        return redirect()->back()->with('success', 'Segnalazione inviata. Grazie per il tuo contributo!');
    }
}
