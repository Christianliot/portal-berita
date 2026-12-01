<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = News::with('category')->published()
            ->where('is_slider', true)->latest()->take(5)->get();

        $latest = News::with('category')->published()->latest()->paginate(9);

        return view('home', compact('sliders', 'latest'));
    }

    public function show(News $news)
    {
        abort_unless($news->status === 'published', 404);

        $related = News::with('category')->published()
            ->where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->latest()->take(3)->get();

        return view('news.show', compact('news', 'related'));
    }

    public function category(Category $category)
    {
        $newsList = $category->news()->with('category')->published()->latest()->paginate(9);

        return view('category', compact('category', 'newsList'));
    }
}