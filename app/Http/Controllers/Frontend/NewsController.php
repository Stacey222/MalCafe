<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\WebsiteSetting;

class NewsController extends Controller
{
    public function index()
    {
        return view('frontend.news.index', [
            'settings' => WebsiteSetting::current(),
            'newsItems' => News::where('is_published', true)->latest()->paginate(9),
        ]);
    }

    public function show(News $news)
    {
        abort_unless($news->is_published, 404);

        return view('frontend.news.show', [
            'settings' => WebsiteSetting::current(),
            'news' => $news->load('images'),
        ]);
    }
}
