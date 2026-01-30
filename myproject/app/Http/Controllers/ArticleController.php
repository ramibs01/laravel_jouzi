<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    //// Tableau statique des articles
    private $articles = [
        [
            'id' => 1,
            'title' => 'Premier article',
            'content' => 'Contenu du premier article'
        ],
        [
            'id' => 2,
            'title' => 'Deuxième article',
            'content' => 'Contenu du deuxième article'
        ],
        [
            'id' => 3,
            'title' => 'Troisième article',
            'content' => 'Contenu du troisième article'
        ]
    ];

    // Afficher la liste des articles
    public function index()
    {
        return view('articles.index', [
            'articles' => $this->articles
        ]);
    }

    // Afficher le détail d’un article
    public function show($id)
    {
        $article = collect($this->articles)->firstWhere('id', $id);

        if (!$article) {
            abort(404);
        }

        return view('articles.show', [
            'article' => $article
        ]);
    }
}
