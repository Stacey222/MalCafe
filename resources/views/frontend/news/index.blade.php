@extends('frontend.layouts.app')

@section('title', 'News - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"><div></div></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-30">Fresh updates</span>
                        <h1 class="sb-mb-30">MalCafe <span>News</span></h1>
                        <p class="sb-text sb-text-lg sb-mb-30">Stories, campaigns, and updates from MalCafe.</p>
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li><a href="{{ route('home') }}" data-no-swup>Home</a></li>
                                <li><a>News</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-90-60">
    <div class="container">
        <div class="row">
            @forelse ($newsItems as $news)
                <div class="col-lg-4">
                    <div class="sb-menu-item sb-mb-30 malcafe-news-card">
                        <a href="{{ route('news.show', $news) }}" data-no-swup class="sb-cover-frame">
                            <img src="{{ $news->featured_image ? \Illuminate\Support\Facades\Storage::url($news->featured_image) : asset('assets/frontend/img/blog/'.(($loop->index % 6) + 1).'.jpg') }}" alt="{{ $news->title }}">
                        </a>
                        <div class="sb-card-tp"><h4 class="sb-card-title">{{ $news->title }}</h4></div>
                        <div class="sb-description">
                            <p class="sb-text sb-mb-20">{{ $news->caption ?: \Illuminate\Support\Str::limit($news->description ?: $news->content, 120) }}</p>
                            <a href="{{ route('news.show', $news) }}" data-no-swup class="malcafe-wa-button">
                                Read detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text text-center">No news yet.</p></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $newsItems->links() }}</div>
    </div>
</section>
@endsection
