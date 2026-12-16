<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Article::where('is_validated', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($request->filled('limit')) {
            $limit = max(1, min(50, (int) $request->query('limit')));
            $query->limit($limit);
        }

        $articles = $query->get()
            ->map(fn (Article $article) => $article->toClientArray())
            ->values();

        return response()->json($articles);
    }

    public function show(Article $article): JsonResponse
    {
        if (!$article->is_validated) {
            abort(404);
        }

        return response()->json($article->toClientArray());
    }
}
