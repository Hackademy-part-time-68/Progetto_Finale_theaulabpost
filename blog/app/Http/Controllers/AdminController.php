<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Report;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingArticles = Article::where('approved', false)->get();
        $reports = Report::where('resolved', false)->with(['article', 'user'])->latest()->get();
        
        return view('admin.dashboard', [
            'title' => 'Pannello Admin',
            'pendingArticles' => $pendingArticles,
            'reports' => $reports
        ]);
    }
    
    public function approve($id)
    {
        $article = Article::findOrFail($id);
        $article->approved = true;
        $article->save();
        
        return redirect()->route('admin.dashboard')->with('success', 'Articolo approvato!');
    }
    
    public function reject($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        
        return redirect()->route('admin.dashboard')->with('success', 'Articolo rifiutato ed eliminato.');
    }
    
    public function toggleFactCheck($id)
    {
        $article = Article::findOrFail($id);
        $article->fact_checked = !$article->fact_checked;
        $article->save();
        
        $status = $article->fact_checked ? 'verificato' : 'non verificato';
        return redirect()->back()->with('success', "Articolo marcato come {$status}");
    }
    
    public function resolveReport($id)
    {
        $report = Report::findOrFail($id);
        $report->resolved = true;
        $report->save();
        
        return redirect()->back()->with('success', 'Segnalazione risolta!');
    }
}
