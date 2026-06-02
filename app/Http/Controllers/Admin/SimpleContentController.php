<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
use App\Models\VipMember;

class SimpleContentController extends Controller
{
    public function events()
    {
        return view('admin.simple.index', [
            'title' => 'Events',
            'items' => Event::latest()->paginate(15),
            'columns' => ['title', 'event_date', 'is_active'],
        ]);
    }

    public function vipMembers()
    {
        return view('admin.simple.index', [
            'title' => 'VIP Members',
            'items' => VipMember::latest()->paginate(15),
            'columns' => ['name', 'phone', 'tier'],
        ]);
    }

    public function news()
    {
        return view('admin.simple.index', [
            'title' => 'News',
            'items' => News::latest()->paginate(15),
            'columns' => ['title', 'slug', 'is_published'],
        ]);
    }
}
