<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\JobApplication;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ArticleApprovedMail;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->is_admin) {
                abort(403);
            }

            return $next($request);
        });
    }
    public function dashboard()
    {
        $pendingArticles = Article::where('approved', false)->get();
        $reports = Report::where('resolved', false)->with(['article', 'user'])->latest()->get();
        $jobApplications = JobApplication::whereNull('assigned_role')->latest()->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        
        return view('admin.dashboard', [
            'title' => 'Pannello Admin',
            'pendingArticles' => $pendingArticles,
            'reports' => $reports,
            'jobApplications' => $jobApplications,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }
    
    public function approve($id)
    {
        $article = Article::with('user')->findOrFail($id);
        $article->approved = true;
        $article->save();

        if ($article->user && $article->user->email) {
            Mail::to($article->user->email)->send(new ArticleApprovedMail($article));
        }
        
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

    public function assignJobRole(Request $request, $id)
    {
        $validated = $request->validate([
            'assigned_role' => 'nullable|in:admin,writer,revisionatore',
        ]);

        $application = JobApplication::findOrFail($id);
        $application->assigned_role = $validated['assigned_role'] ?? null;
        $application->save();

        return redirect()->back()->with('success', 'Ruolo assegnato alla candidatura.');
    }

    public function rejectJobApplication($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->delete();

        return redirect()->back()->with('success', 'Candidatura scartata.');
    }
}
