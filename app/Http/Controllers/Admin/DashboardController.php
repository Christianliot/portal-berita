<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'Total Kategori' => Category::count(),
            'Total Berita' => News::count(),
            'Published' => News::where('status', 'published')->count(),
            'Draft' => News::where('status', 'draft')->count(),
            'Tampil di Slider' => News::where('is_slider', true)->count(),
        ];

        $latest = News::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}