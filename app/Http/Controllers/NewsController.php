<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\NewsService;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('country')
            ->orderByDesc('published_at')
            ->paginate(10);

        $summary = [
            'total' => News::count(),
            'today' => News::whereDate('published_at', today())->count(),
            'sources' => News::distinct('source')->count('source'),
        ];

        return view('news.index', compact('news', 'summary'));
    }

    public function sync(NewsService $service)
    {
        $service->sync();

        return redirect()
            ->route('news.index')
            ->with('success', 'News berhasil diperbarui.');
    }
}