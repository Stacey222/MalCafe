@extends('frontend.layouts.app')

@section('title', $news->title.' - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-30">News</span>
                        <h1 class="sb-mb-30">{{ $news->title }}</h1>
                        @if ($news->caption)<p class="sb-text sb-text-lg">{{ $news->caption }}</p>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-90-60">
    <div class="container">
        @if ($news->featured_image)
            <div class="sb-mb-60">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($news->featured_image) }}" alt="{{ $news->title }}" style="width:100%; max-height:520px; object-fit:cover;">
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="sb-text" style="white-space: pre-line;">{{ $news->description ?: $news->content }}</p>
            </div>
        </div>

        @if ($news->images->isNotEmpty())
            <div class="row sb-mt-60">
                @foreach ($news->images as $image)
                    <div class="col-lg-4">
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($image->image) }}" data-fancybox="news-gallery" data-no-swup>
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($image->image) }}" alt="{{ $news->title }}" class="sb-mb-30" style="width:100%; height:260px; object-fit:cover;">
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
