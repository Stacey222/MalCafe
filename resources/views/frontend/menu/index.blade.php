@extends('frontend.layouts.app')

@section('title', 'Menu - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"><div></div></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">

                        <span class="sb-suptitle sb-mb-30">Fresh from MalCafe</span>

                        <h1 class="sb-mb-30">
                            Our <span>Menu</span>
                        </h1>

                        <p class="sb-text sb-text-lg sb-mb-30">
                            Our menu is ready to accompany your days
                        </p>

                        <!-- Breadcrumb -->
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>
                                    <a>Menu</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-menu-section sb-p-90-60">
    <div class="container">
        <div class="text-center sb-mb-60">
            <p class="sb-text sb-text-lg">Our menu is ready to accompany your days</p>
        </div>

        <div class="row">
            @forelse ($menus as $index => $menu)
                @php
                    $image = $menu->image
                        ? \Illuminate\Support\Facades\Storage::url($menu->image)
                        : asset('assets/frontend/img/menu/'.(($index % 6) + 1).'.jpg');
                @endphp

                <div class="col-lg-4 col-md-6">
                    <a data-fancybox="menu" data-no-swup href="{{ $image }}" class="sb-menu-item sb-mb-30">
                        <div class="sb-cover-frame">
                            <img src="{{ $image }}" alt="{{ $menu->name }}">
                            @if ($menu->is_best_seller)
                                <div class="sb-badge sb-hot"><i class="fas fa-star"></i> Bestseller</div>
                            @endif
                        </div>

                        <div class="sb-card-tp">
                            <h4 class="sb-card-title">{{ $menu->name }}</h4>
                            <div class="sb-price"><sub>Rp</sub> {{ number_format($menu->price, 0, ',', '.') }}</div>
                        </div>

                        <div class="sb-description">
                            <p class="sb-text sb-mb-15">
                                {{ $menu->description ?: 'Freshly prepared by MalCafe.' }}
                            </p>
                            <p class="sb-text sb-text-sm sb-mb-15">
                                {{ $menu->category?->name }}
                            </p>
                            <ul class="sb-stars">
                                @for ($i = 0; $i < 5; $i++)
                                    <li><i class="fas fa-star"></i></li>
                                @endfor
                            </ul>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-lg-12">
                    <p class="sb-text text-center">No active menus found.</p>
                </div>
            @endforelse
        </div>

        <div class="sb-pagination-frame">
            {{ $menus->links() }}
        </div>
    </div>
</section>
@endsection
