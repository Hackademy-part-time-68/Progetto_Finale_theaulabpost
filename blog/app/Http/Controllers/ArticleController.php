<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('approved', true);
        
        // Se c'è una ricerca, filtra gli articoli
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('category', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('body', 'LIKE', '%' . $searchTerm . '%');
            });
        }
        
        $articles = $query->get();
        
        return view('articoli.index', [
            'title' => $request->has('search') && $request->search != '' ? 'Risultati ricerca: ' . $request->search : 'Tutti gli articoli',
            'articles' => $articles
        ]);
    }
    
    public function show($id)
    {
        $article = Article::findOrFail($id);
        
        return view('articoli.show', [
            'title' => $article->title,
            'article' => $article
        ]);
    }
    
    public function create()
    {
        return view('articoli.create', [
            'title' => 'Crea nuovo articolo'
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'category' => 'required|max:50',
            'description' => 'required|max:255',
            'body' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Il titolo è obbligatorio',
            'category.required' => 'La categoria è obbligatoria',
            'description.required' => 'La descrizione è obbligatoria',
            'body.required' => 'Il corpo dell\'articolo è obbligatorio',
            'image.image' => 'Il file deve essere un\'immagine',
            'image.max' => 'L\'immagine non può superare i 2MB',
        ]);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image'] = $imagePath;
        }
        
        $validated['approved'] = false;
        $validated['user_id'] = Auth::id();
        
        Article::create($validated);
        
        return redirect()->route('articoli.index')->with('success', 'Articolo inviato! Sarà pubblicato dopo l\'approvazione.');
    }
    
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Non autorizzato');
        }
        
        return view('articoli.edit', [
            'title' => 'Modifica articolo',
            'article' => $article
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Non autorizzato');
        }
        
        $validated = $request->validate([
            'title' => 'required|max:150',
            'category' => 'required|max:50',
            'description' => 'required|max:255',
            'body' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Il titolo è obbligatorio',
            'category.required' => 'La categoria è obbligatoria',
            'description.required' => 'La descrizione è obbligatoria',
            'body.required' => 'Il corpo dell\'articolo è obbligatorio',
            'image.image' => 'Il file deve essere un\'immagine',
            'image.max' => 'L\'immagine non può superare i 2MB',
        ]);
        
        if ($request->hasFile('image')) {
            // Elimina la vecchia immagine se esiste
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image'] = $imagePath;
        }
        
        $validated['approved'] = false;
        
        $article->update($validated);
        
        return redirect()->route('articoli.index')->with('success', 'Articolo modificato! Sarà ripubblicato dopo l\'approvazione.');
    }
    
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        
        if ($article->user_id !== Auth::id()) {
            abort(403, 'Non autorizzato');
        }
        
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        
        $article->delete();
        
        return redirect()->back()->with('success', 'Articolo eliminato con successo');
    }
}
