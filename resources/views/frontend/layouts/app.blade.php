<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#F5C332">
    <link rel="shortcut icon" href="{{ asset('assets/frontend/img/ui/logo.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/mapbox-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/plugins/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
    <title>@yield('title', ($settings->cafe_name ?? 'MalCafe'))</title>
    <style>
        .malcafe-nav-dropdown {
            position: relative;
        }

        .malcafe-more-btn {
            position: relative;
            background: transparent;
            border: 0;
            padding: 0;
            margin: 0;
            color: #231E41;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            height: 100%;
        }

        .malcafe-more-btn i {
            font-size: 10px;
        }

        .malcafe-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 190px;
            padding: 12px 0;
            margin-top: 0;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.25s ease;
            z-index: 9999;
        }

        .malcafe-nav-dropdown:after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            height: 24px;
        }

        .malcafe-nav-dropdown:hover .malcafe-dropdown-menu,
        .malcafe-nav-dropdown:focus-within .malcafe-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .malcafe-dropdown-menu li {
            display: block;
            width: 100%;
        }

        .malcafe-dropdown-menu li a {
            display: block;
            padding: 10px 20px;
            color: #231E41;
            font-size: 14px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .malcafe-dropdown-menu li a:hover {
            background: #F5C332;
            color: #231E41;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sb-app">
        <div class="sb-preloader">
            <div class="sb-preloader-bg"></div>
            <div class="sb-preloader-body">
                <div class="sb-loading">
                    <div class="sb-percent"><span class="sb-preloader-number" data-count="101">00</span><span>%</span></div>
                </div>
                <div class="sb-loading-bar"><div class="sb-bar"></div></div>
            </div>
        </div>

        <div class="sb-click-effect"></div>
        <div class="sb-load"></div>

        <div class="sb-top-bar-frame">
            <div class="sb-top-bar-bg"></div>
            <div class="container">
                <div class="sb-top-bar">
                    <a href="{{ route('home') }}" class="sb-logo-frame" data-no-swup>
                        @if (! empty($settings?->logo))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($settings->logo) }}" alt="{{ $settings->cafe_name ?? 'MalCafe' }}">
                        @else
                            <img src="{{ asset('assets/frontend/img/ui/logo.svg') }}" alt="{{ $settings->cafe_name ?? 'MalCafe' }}">
                        @endif
                    </a>

                    <div class="sb-right-side">
                        <nav id="sb-dynamic-menu" class="sb-menu-transition">
                            <ul class="sb-navigation">
                                <li class="{{ request()->routeIs('home') ? 'sb-active' : '' }}">
                                    <a href="{{ route('home') }}" data-no-swup>Home</a>
                                </li>

                                <li class="{{ request()->routeIs('about') ? 'sb-active' : '' }}">
                                    <a href="{{ route('about') }}" data-no-swup>About</a>
                                </li>

                                <li class="{{ request()->routeIs('menu') ? 'sb-active' : '' }}">
                                    <a href="{{ route('menu') }}" data-no-swup>Menu</a>
                                </li>

                                <li class="{{ request()->routeIs('reservation.*') ? 'sb-active' : '' }}">
                                    <a href="{{ route('reservation.create') }}" data-no-swup>Reservation</a>
                                </li>

                                <li class="malcafe-nav-dropdown {{ request()->routeIs('community.*', 'career.*', 'news.*') || request()->routeIs('partnership') ? 'sb-active' : '' }}">
                                    <button type="button" class="malcafe-more-btn">
                                        More <i class="fas fa-chevron-down"></i>
                                    </button>

                                    <ul class="malcafe-dropdown-menu">
                                        <li>
                                            <a href="{{ route('community.index') }}" data-no-swup>Community</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('career.index') }}" data-no-swup>Career</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('news.index') }}" data-no-swup>News</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('partnership') }}" data-no-swup>Partnership</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>

                        <div class="sb-buttons-frame">
                            <a href="{{ route('reservation.create') }}" data-no-swup class="sb-btn sb-btn-2 sb-btn-gray sb-btn-icon sb-m-0">
                                <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                            </a>
                            <div class="sb-menu-btn"><span></span></div>
                            <div class="sb-info-btn"><span></span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sb-info-bar">
                <div class="sb-infobar-content">
                    <div class="sb-ib-title-frame sb-mb-30">
                        <h4>Contact</h4><i class="fas fa-arrow-down"></i>
                    </div>
                    <ul class="sb-list sb-mb-30">
                        <li><b>Address:</b><span>{{ $settings->address ?? 'MalCafe address is managed from admin.' }}</span></li>
                        <li><b>Working hours:</b><span>{{ $settings->opening_hours ?? 'Daily, 08:00 - 22:00' }}</span></li>
                        <li><b>WhatsApp:</b><span>{{ $settings->whatsapp ?? '-' }}</span></li>
                        <li><b>Instagram:</b><span>{{ $settings->instagram ?? '-' }}</span></li>
                    </ul>

                    <div class="sb-ib-title-frame sb-mb-30">
                        <h4>Gallery</h4><i class="fas fa-arrow-down"></i>
                    </div>
                    <ul class="sb-instagram sb-mb-30">
                        @isset($infoBarGalleries)
                            @forelse ($infoBarGalleries->take(6) as $gallery)
                                <li><a href="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" data-fancybox="sidebar-gallery" data-no-swup><img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" alt="{{ $gallery->caption }}"></a></li>
                            @empty
                                @foreach (range(1, 6) as $image)
                                    <li><a href="{{ asset('assets/frontend/img/instagram/'.$image.'.jpg') }}" data-fancybox="sidebar-gallery" data-no-swup><img src="{{ asset('assets/frontend/img/instagram/'.$image.'.jpg') }}" alt="Gallery"></a></li>
                                @endforeach
                            @endforelse
                        @else
                            @foreach (range(1, 6) as $image)
                                <li><a href="{{ asset('assets/frontend/img/instagram/'.$image.'.jpg') }}" data-fancybox="sidebar-gallery" data-no-swup><img src="{{ asset('assets/frontend/img/instagram/'.$image.'.jpg') }}" alt="Gallery"></a></li>
                            @endforeach
                        @endisset
                    </ul>
                </div>
                <div class="sb-info-bar-footer">
                    <ul class="sb-social">
                        <li><a href="{{ $settings->instagram ?? '#.' }}" data-no-swup><i class="fab fa-instagram"></i></a></li>
                        <li><a href="{{ $settings->whatsapp ? 'https://wa.me/'.preg_replace('/\D+/', '', $settings->whatsapp) : '#.' }}" data-no-swup><i class="fab fa-whatsapp"></i></a></li>
                    </ul>
                </div>
            </div>

            <div class="sb-minicart">
                <div class="sb-minicart-content">
                    <div class="sb-ib-title-frame sb-mb-30">
                        <h4>Featured menu</h4><i class="fas fa-arrow-down"></i>
                    </div>
                    @isset($featuredMenus)
                        @forelse ($featuredMenus->take(5) as $menu)
                            <a href="{{ route('menu') }}" data-no-swup class="sb-menu-item sb-menu-item-sm sb-mb-15">
                                <div class="sb-cover-frame">
                                    <img src="{{ $menu->image ? \Illuminate\Support\Facades\Storage::url($menu->image) : asset('assets/frontend/img/menu/1.jpg') }}" alt="{{ $menu->name }}">
                                </div>
                                <div class="sb-card-tp">
                                    <h4 class="sb-card-title">{{ $menu->name }}</h4>
                                    <div class="sb-price"><sub>Rp</sub> {{ number_format($menu->price, 0, ',', '.') }}</div>
                                </div>
                            </a>
                        @empty
                            <p class="sb-text">Featured menu will appear after admin marks menus as bestseller.</p>
                        @endforelse
                    @endisset
                </div>
            </div>
        </div>

        <div id="sb-dynamic-content" class="sb-transition-fade">
            <main class="malcafe-page-content {{ request()->routeIs('home', 'menu', 'reservation.*') ? 'malcafe-page-content--flush' : '' }}">
                @yield('content')
            </main>

            <footer>
                <div class="container">
                    <div class="sb-footer-frame">
                        <a href="{{ route('home') }}" class="sb-logo-frame" data-no-swup>
                            <img src="{{ asset('assets/frontend/img/ui/logo.svg') }}" alt="{{ $settings->cafe_name ?? 'MalCafe' }}">
                        </a>
                        <ul class="sb-social">
                            <li><a href="{{ $settings->instagram ?? '#.' }}" data-no-swup><i class="fab fa-instagram"></i></a></li>
                            <li><a href="{{ $settings->whatsapp ? 'https://wa.me/'.preg_replace('/\D+/', '', $settings->whatsapp) : '#.' }}" data-no-swup><i class="fab fa-whatsapp"></i></a></li>
                        </ul>
                        <div class="sb-copy">&copy; {{ date('Y') }} {{ $settings->cafe_name ?? 'MalCafe' }}. All Rights Reserved.</div>
                    </div>
                </div>
            </footer>
        </div>

        @isset($promos)
            @php $popupPromo = $promos->firstWhere('is_popup', true) ?? $promos->first(); @endphp
            @if ($popupPromo)
                <div class="sb-popup-frame">
                    <div class="sb-popup-body">
                        <div class="sb-close-popup">+</div>
                        <div class="sb-promo-content">
                            <div class="sb-text-frame">
                                <h3 class="sb-mb-15">{{ $popupPromo->title }}</h3>
                                <p class="sb-text sb-text-sm sb-mb-15">{{ $popupPromo->description }}</p>
                                <a href="{{ route('menu') }}" data-no-swup class="sb-btn sb-ppc">
                                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                                    <span>View menu</span>
                                </a>
                            </div>
                            <div class="sb-image-frame">
                                <div class="sb-illustration-5">
                                    <img src="{{ $popupPromo->image ? \Illuminate\Support\Facades\Storage::url($popupPromo->image) : asset('assets/frontend/img/illustrations/cup.png') }}" alt="{{ $popupPromo->title }}" class="sb-cup">
                                    <div class="sb-cirkle-1"></div>
                                    <div class="sb-cirkle-2"></div>
                                    <div class="sb-cirkle-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endisset
    </div>

    <script src="{{ asset('assets/frontend/js/plugins/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/smooth-scroll.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/swup.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/swiper.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/datepicker.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/isotope.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/sticky.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/mapbox.min.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/plugins/fancybox.min.js') }}"></script>
    <script>
        window.MALCAFE_MAPBOX_TOKEN = @json(env('MAPBOX_PUBLIC_TOKEN'));
    </script>
    <script src="{{ asset('assets/frontend/js/main.js') }}"></script>
    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () {
                var preloader = document.querySelector('.sb-preloader');
                if (preloader) {
                    preloader.classList.add('sb-hidden');
                }
            }, 1800);
        });
    </script>
    @stack('scripts')
</body>

</html>
