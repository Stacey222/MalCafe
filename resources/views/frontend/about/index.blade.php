@extends('frontend.layouts.app')

@section('title', 'About - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm malcafe-hero-tight">
    <div class="sb-bg-1"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-20">Our Journey</span>
                        <h1 class="sb-mb-20">{{ $settings->cafe_name ?? 'MalCafe' }} grew from a daily coffee ritual.</h1>
                        <p class="sb-text sb-text-lg sb-mb-20">MalCafe is built as a friendly neighborhood space where coffee, meals, and community programs work together.</p>
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li><a href="{{ route('home') }}" data-no-swup>Home</a></li>
                                <li><a>About</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="malcafe-story" class="sb-p-0-90">
    <div class="container">
        <div class="malcafe-story-section text-center">
            <img src="{{ asset('assets/frontend/img/barista/kopi.png') }}" alt="MalCafe coffee story" class="malcafe-story-img malcafe-story-img-left">
            <img src="{{ asset('assets/frontend/img/barista/baristi.png') }}" alt="MalCafe barista story" class="malcafe-story-img malcafe-story-img-right">
            <div class="row justify-content-center">
                <div class="col-lg-7 malcafe-story-content">
                    <span class="sb-suptitle sb-mb-20">MALCAFE STORY</span>
                    <h2 class="sb-mb-30">A warm cafe built around daily rituals.</h2>
                    <p class="sb-text sb-text-lg">MalCafe began from the simple joy of sharing good coffee at the right table. Today, every cup, meal, and event is shaped to make guests feel welcomed, connected, and ready to return.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-90">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 sb-mb-30">
                <div class="malcafe-mission-card">
                    <span class="sb-suptitle sb-mb-20" style="color:#F5C332;">Our Mission</span>
                    <h2 class="sb-mb-30" style="color:#fff;">Serve comfort, craft, and community in every visit.</h2>
                    <p style="color:#d8d6e5;">We focus on reliable menus, thoughtful service, transparent reservations, and strong local partnerships so MalCafe can become a daily home for work, gatherings, and celebrations.</p>
                </div>
            </div>
            <div class="col-lg-6 sb-mb-30">
                <img src="{{ asset('assets/frontend/img/about/mission.png') }}" alt="MalCafe mission" class="malcafe-mission-img">
            </div>
        </div>
    </div>
</section>

<section class="sb-team sb-p-0-60">
    <div class="container">
        <div class="row justify-content-center text-center sb-mb-60">
            <div class="col-lg-8">
                <h2 class="sb-mb-20">They will brew for you</h2>
                <p class="sb-text sb-text-lg sb-mb-30">Meet the MalCafe baristas behind every balanced cup, warm table, and daily coffee ritual. They keep the counter calm, the coffee consistent, and the welcome genuine.</p>
                <a href="#malcafe-story" data-no-swup class="sb-btn">
                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                    <span>More about us</span>
                </a>
            </div>
        </div>

        <div class="row">
            @foreach ($baristas as $barista)
                <div class="col-lg-4">
                    <div class="sb-team-member sb-mb-30">
                        <div class="sb-photo-frame sb-mb-15">
                            <img src="{{ $barista['photo_url'] }}" alt="{{ $barista['name'] }}">
                        </div>
                        <div class="sb-member-description">
                            <h3 class="sb-mb-10">{{ $barista['name'] }}</h3>
                            <p class="sb-text sb-text-sm sb-mb-10">{{ $barista['position'] }}</p>
                            <ul class="sb-social">
                                <li><a href="{{ $barista['instagram_url'] }}" target="_blank" rel="noopener" data-no-swup><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
