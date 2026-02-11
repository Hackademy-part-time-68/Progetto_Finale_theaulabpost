<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;

class PagesController extends Controller
{
    public function showWelcome()
    {
        $articles = Article::with(['user', 'category', 'tags'])->where('approved', true)->latest()->get();
        
        return view('welcome', [
            'title' => '',
            'articles' => $articles,
        ]);
    }


    public function showArticles()
    {
        $category = request('category');
        $query = Article::with(['user', 'category', 'tags'])->where('approved', true);

        if ($category) {
            $query->where(function ($q) use ($category) {
                $q->whereHas('category', function ($cq) use ($category) {
                    $cq->where('name', $category);
                })->orWhere('category', $category);
            });
        }

        $articles = $query->latest()->get();

        return view('articles', [
            'title' => $category ? 'Categoria: ' . $category : 'Articoli',
            'articles' => $articles,
        ]);
    }



     public function chiSiamo()
       {
         $peoples = [
            1 => ['name' => 'Alessandro', 'role' => 'Sviluppatore', 'visible' => true],
            2 => ['name' => 'Francesco', 'role' => 'Designer', 'visible' => true],
         ];
     
         return view('chi_siamo', [
             'title' => 'Chi Siamo',
             'peoples' => $peoples,
         ]);
        }



      public function giudaPhp($id)
      {
        $articles = [ 
            1 => ['title' => 'Guida PHP', 'category' => 'sviluppo web', 'visible' => true, 'content' => '<p>Guida completa al linguaggio PHP per principianti e sviluppatori.</p>'],
            2 => ['title' => 'Rotte in Laravel', 'category' => 'sviluppo web','visible' => true, 'content' => '<p>Impara a gestire le rotte in Laravel in modo efficace.</p>'],
            3 => ['title' => 'Flex in CSS', 'category' => 'sviluppo web', 'visible' => true, 'content' => '<p>Tutorial completo su Flexbox per layout responsive.</p>'],
            4 => ['title' => 'Introduzione a JS', 'category' => 'sviluppo web', 'visible' => true, 'content' => '<p>Le basi di JavaScript per iniziare a programmare.</p>'],
          ];
          
          return view('guidaphp', [
              'title' => $articles[$id]['title'],
              'category' => $articles[$id]['category'],
              'content' => $articles[$id]['content'],
          ]);
      }
 
      public function alessandro($id)
      {
        $peoples = [
            1 => ['name' => 'Alessandro', 'role' => 'Sviluppatore', 'visible' => true, 'content' => '<p>Sviluppatore web con esperienza in Laravel e PHP.</p>'],
            2 => ['name' => 'Francesco', 'role' => 'Designer', 'visible' => true, 'content' => '<p>Designer creativo specializzato in UI/UX.</p>'],
        ];
        
        return view('alessandro', [
            'title' => $peoples[$id]['name'],
            'role' => $peoples[$id]['role'],
            'content' => $peoples[$id]['content'],
        ]); 

      } 
}


















