<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['user', 'category', 'tags'])->where('approved', true);
        $category = $request->get('category');
        
        // Se c'è una categoria, filtra gli articoli
        if ($category) {
            $query->where(function ($q) use ($category) {
                $q->whereHas('category', function ($cq) use ($category) {
                    $cq->where('name', $category);
                })->orWhere('category', $category);
            });
        }

        // Se c'è una ricerca, filtra gli articoli
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('category', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('body', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhereHas('category', function ($cq) use ($searchTerm) {
                      $cq->where('name', 'LIKE', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $articles = $query->get();
        
        $title = 'Tutti gli articoli';
        if ($category) {
            $title = 'Categoria: ' . $category;
        } elseif ($request->has('search') && $request->search != '') {
            $title = 'Risultati ricerca: ' . $request->search;
        }

        return view('articoli.index', [
            'title' => $title,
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
            'title' => 'Crea nuovo articolo',
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|max:255',
            'body' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ], [
            'title.required' => 'Il titolo è obbligatorio',
            'category_id.required' => 'La categoria è obbligatoria',
            'description.required' => 'La descrizione è obbligatoria',
            'body.required' => 'Il corpo dell\'articolo è obbligatorio',
            'image.image' => 'Il file deve essere un\'immagine',
            'image.max' => 'L\'immagine non può superare i 2MB',
        ]);

        $category = Category::find($validated['category_id']);
        $validated['category'] = $category ? $category->name : null;
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
            $validated['image'] = $imagePath;
        }
        
        $validated['approved'] = false;
        $validated['user_id'] = Auth::id();
        
        $article = Article::create($validated);

        if ($request->filled('tags')) {
            $article->tags()->sync($validated['tags']);
        }
        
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
            'article' => $article,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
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
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|max:255',
            'body' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ], [
            'title.required' => 'Il titolo è obbligatorio',
            'category_id.required' => 'La categoria è obbligatoria',
            'description.required' => 'La descrizione è obbligatoria',
            'body.required' => 'Il corpo dell\'articolo è obbligatorio',
            'image.image' => 'Il file deve essere un\'immagine',
            'image.max' => 'L\'immagine non può superare i 2MB',
        ]);

        $category = Category::find($validated['category_id']);
        $validated['category'] = $category ? $category->name : null;
        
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

        $article->tags()->sync($validated['tags'] ?? []);
        
        return redirect()->route('articoli.index')->with('success', 'Articolo modificato! Sarà ripubblicato dopo l\'approvazione.');
    }
    
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        $user = Auth::user();
        $isOwner = $article->user_id === Auth::id();
        $isAdmin = $user && $user->is_admin;
        $isReviewer = $user && $user->is_reviewer;

        if (! $isOwner && ! $isAdmin && ! $isReviewer) {
            abort(403, 'Non autorizzato');
        }
        
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        
        $article->delete();
        
        return redirect()->back()->with('success', 'Articolo eliminato con successo');
    }
}
