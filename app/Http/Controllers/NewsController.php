<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::published()
            ->with('author')
            ->latest('published_at');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $news = $query->paginate(9);

        // Get latest news for sidebar
        $latestNews = News::published()
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('news.index', compact('news', 'latestNews'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views
        $news->incrementViews();

        // Get related news
        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        // Get latest news for sidebar
        $latestNews = News::published()
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('news.show', compact('news', 'relatedNews', 'latestNews'));
    }
}