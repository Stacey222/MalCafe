@extends('frontend.layouts.app')

@section('title', ($settings->cafe_name ?? 'MalCafe').' - Cafe, Community, Reservation')

@section('content')
<section class="sb-banner">
    <div class="sb-bg-1"><div></div></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title">
                        <span class="sb-suptitle sb-mb-30">{{ $settings->opening_hours ?? 'Daily, 08:00 - 22:00' }}</span>
                        <h1 class="sb-mb-30">{{ $settings->cafe_name ?? 'MalCafe' }} <span>creates</span><br> coffee, meals,<br> and community.</h1>
                        <p class="sb-text sb-text-lg sb-mb-30">{{ $settings->address ?? 'A warm cafe for reservations, communities, events, and partnerships.' }}</p>
                        <a href="{{ route('menu') }}" data-no-swup class="sb-btn">
                            <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/menu.svg') }}" alt="icon"></span>
                            <span>Our menu</span>
                        </a>
                        <a href="{{ route('about') }}" data-no-swup class="sb-btn sb-btn-2 sb-btn-gray">
                            <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                            <span>About Us</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sb-illustration-1">
                    <img src="{{ asset('assets/frontend/img/illustrations/girlcup.png') }}" alt="MalCafe welcome" class="sb-girl">
                    <div class="sb-cirkle-1"></div>
                    <div class="sb-cirkle-2"></div>
                    <div class="sb-cirkle-3"></div>
                    <div class="sb-cirkle-4"></div>
                    <div class="sb-cirkle-5"></div>
                    <img src="{{ asset('assets/frontend/img/illustrations/3.svg') }}" alt="decor" class="sb-pik-1">
                    <img src="{{ asset('assets/frontend/img/illustrations/1.svg') }}" alt="decor" class="sb-pik-2">
                    <img src="{{ asset('assets/frontend/img/illustrations/2.svg') }}" alt="decor" class="sb-pik-3">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-60-0">
    <div class="container">
        <div class="row flex-md-row-reverse">
            <div class="col-lg-6 align-self-center sb-mb-30">
                <h2 class="sb-mb-60">We are doing more than <br>you expect</h2>
                <ul class="sb-features">
                    <li class="sb-features-item sb-mb-60">
                        <div class="sb-number">01</div>
                        <div class="sb-feature-text">
                            <h3 class="sb-mb-15">Reservation-ready seating</h3>
                            <p class="sb-text">Indoor and outdoor tables are managed through MalCafe reservation capacity.</p>
                        </div>
                    </li>
                    <li class="sb-features-item sb-mb-60">
                        <div class="sb-number">02</div>
                        <div class="sb-feature-text">
                            <h3 class="sb-mb-15">Fresh menu from admin</h3>
                            <p class="sb-text">Menu items, prices, images, and bestseller flags are controlled from the dashboard.</p>
                        </div>
                    </li>
                    <li class="sb-features-item sb-mb-60">
                        <div class="sb-number">03</div>
                        <div class="sb-feature-text">
                            <h3 class="sb-mb-15">Community and event support</h3>
                            <p class="sb-text">Communities with at least 10 members can register for free room benefits, discounts, and support.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 align-self-center">
                <div class="sb-illustration-2 sb-mb-90">
                    <div class="sb-interior-frame">
                        <img src="{{ asset('assets/frontend/img/illustrations/interiormalcafe.png') }}" alt="MalCafe interior" class="sb-interior">
                    </div>
                    <div class="sb-square"></div>
                    <div class="sb-cirkle-1"></div>
                    <div class="sb-cirkle-2"></div>
                    <div class="sb-cirkle-3"></div>
                    <div class="sb-cirkle-4"></div>
                    <div class="sb-experience">
                        <div class="sb-exp-content">
                            <p class="sb-h1 sb-mb-10">4</p>
                            <p class="sb-h3">Years Experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">What do you <span>like today?</span></h2>
                <p class="sb-text">Menu categories are loaded from MalCafe database.</p>
            </div>
            <div class="sb-right sb-mb-30">
                <a href="{{ route('menu') }}" data-no-swup class="sb-btn sb-m-0">
                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                    <span>See full menu</span>
                </a>
            </div>
        </div>
        <div class="row">
            @forelse ($menuCategories as $index => $category)
                <div class="col-lg-6">
                    <a href="{{ route('menu', ['category' => $category->slug]) }}" data-no-swup class="sb-categorie-card sb-categorie-card-2 sb-mb-30">
                        <div class="sb-card-body">
                            <div class="sb-category-icon">
                                <img src="{{ asset('assets/frontend/img/categories/'.(($index % 4) + 1).'.png') }}" alt="{{ $category->name }}">
                            </div>
                            <div class="sb-card-descr">
                                <h3 class="sb-mb-10">{{ $category->name }}</h3>
                                <p class="sb-text">{{ $category->menus_count }} active menu item{{ $category->menus_count === 1 ? '' : 's' }}.</p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text">Menu categories will appear after admin creates them.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="sb-short-menu sb-p-0-90">
    <div class="sb-bg-2"><div></div></div>
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Most <span>popular</span> menu</h2>
                <p class="sb-text">Featured menus come from active bestseller records.</p>
            </div>
            <div class="sb-right sb-mb-30">
                <div class="sb-slider-nav">
                    <div class="sb-prev-btn sb-short-menu-prev"><i class="fas fa-arrow-left"></i></div>
                    <div class="sb-next-btn sb-short-menu-next"><i class="fas fa-arrow-right"></i></div>
                </div>
                <a href="{{ route('menu') }}" data-no-swup class="sb-btn">
                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/menu.svg') }}" alt="icon"></span>
                    <span>Full menu</span>
                </a>
            </div>
        </div>
        <div class="swiper-container sb-short-menu-slider-4i">
            <div class="swiper-wrapper">
                @forelse ($featuredMenus as $index => $menu)
                    @php $image = $menu->image ? \Illuminate\Support\Facades\Storage::url($menu->image) : asset('assets/frontend/img/menu/'.(($index % 6) + 1).'.jpg'); @endphp
                    <div class="swiper-slide">
                        <a data-fancybox="menu" data-no-swup href="{{ $image }}" class="sb-menu-item">
                            <div class="sb-cover-frame">
                                <img src="{{ $image }}" alt="{{ $menu->name }}">
                                @if ($menu->is_best_seller)
                                    <div class="sb-badge sb-hot"><i class="fas fa-star"></i> Best</div>
                                @endif
                            </div>
                            <div class="sb-card-tp">
                                <h4 class="sb-card-title">{{ $menu->name }}</h4>
                                <div class="sb-price"><sub>Rp</sub> {{ number_format($menu->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="sb-description">
                                <p class="sb-text sb-mb-15">{{ $menu->description ?: 'Freshly prepared by MalCafe.' }}</p>
                                <ul class="sb-stars">
                                    @for ($i = 0; $i < 5; $i++)
                                        <li><i class="fas fa-star"></i></li>
                                    @endfor
                                </ul>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="swiper-slide"><p class="sb-text">Featured menu will appear after admin marks menus as bestseller.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Active <span>promos</span></h2>
                <p class="sb-text">Promo content is synchronized from the admin dashboard.</p>
            </div>
        </div>
        <div class="row">
            @forelse ($promos as $promo)
                <div class="col-lg-4">
                    <div class="sb-menu-item sb-mb-30">
                        <div class="sb-cover-frame">
                            <img src="{{ $promo->image ? \Illuminate\Support\Facades\Storage::url($promo->image) : asset('assets/frontend/img/gallery/'.(($loop->index % 6) + 1).'.jpg') }}" alt="{{ $promo->title }}">
                        </div>
                        <div class="sb-card-tp">
                            <h4 class="sb-card-title">{{ $promo->title }}</h4>
                        </div>
                        <div class="sb-description">
                            <p class="sb-text sb-mb-15">{{ $promo->description }}</p>
                            <p class="sb-text sb-text-sm">{{ $promo->start_date?->format('d M') }} - {{ $promo->end_date?->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text">No active promos right now.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Gallery <span>preview</span></h2>
                <p class="sb-text">Latest images uploaded from the admin gallery.</p>
            </div>
            <div class="sb-right sb-mb-30">
                <a href="{{ route('gallery') }}" data-no-swup class="sb-btn">
                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                    <span>Open gallery</span>
                </a>
            </div>
        </div>
        <div class="row">
            @forelse ($galleries as $gallery)
                <div class="col-lg-4">
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" data-fancybox="gallery-preview" data-caption="{{ $gallery->caption ?: $gallery->category }}" data-no-swup class="sb-menu-item sb-mb-30 malcafe-gallery-card">
                        <div class="sb-cover-frame">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" alt="{{ $gallery->caption }}">
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text">Gallery images will appear after admin uploads them.</p></div>
            @endforelse
        </div>
    </div>
</section>

<section class="sb-call-to-action">
    <div class="sb-bg-3"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 align-self-center">
                <div class="sb-cta-text">
                    <h2 class="sb-h1 sb-mb-30">Reserve your table.</h2>
                    <p class="sb-text sb-mb-30">Choose date, time, guest count, and indoor or outdoor seating. Admin can approve, cancel, or complete each booking.</p>
                    <a href="{{ route('reservation.create') }}" data-no-swup class="sb-btn">
                        <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                        <span>Book now</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sb-illustration-3">
                    <img src="{{ asset('assets/frontend/img/illustrations/interiorreservasi.png') }}" alt="Reservation" class="sb-phones">
                    <div class="sb-cirkle-1"></div>
                    <div class="sb-cirkle-2"></div>
                    <div class="sb-cirkle-3"></div>
                    <div class="sb-cirkle-4"></div>
                    <img src="{{ asset('assets/frontend/img/illustrations/1.svg') }}" alt="decor" class="sb-pik-1">
                    <img src="{{ asset('assets/frontend/img/illustrations/2.svg') }}" alt="decor" class="sb-pik-2">
                    <img src="{{ asset('assets/frontend/img/illustrations/3.svg') }}" alt="decor" class="sb-pik-3">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-90-60">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 sb-mb-30">
                <span class="sb-suptitle sb-mb-15">Customer voice</span>
                <h2 class="sb-mb-30">Share your <span>MalCafe</span> experience</h2>
                <p class="sb-text sb-mb-30">Your review helps our team improve the table, menu, and community experience. Submitted reviews are saved instantly and shown on this landing page.</p>
                @if (session('testimonial_success'))
                    <div class="alert alert-success">{{ session('testimonial_success') }}</div>
                @endif
                <div class="row">
                    @foreach ($testimonials->take(2) as $testimonial)
                        <div class="col-12">
                            <div class="malcafe-modern-card sb-mb-15" style="padding: 20px;">
                                <strong>{{ $testimonial->is_anonymous ? 'Anonymous' : $testimonial->customer_name }}</strong>
                                <div class="sb-stars sb-mb-10">
                                    @for ($i = 0; $i < $testimonial->rating; $i++)
                                        <i class="fas fa-star" style="color:#F5C332"></i>
                                    @endfor
                                </div>
                                <p class="sb-text">{{ $testimonial->review }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-7">
                <form method="POST" action="{{ route('testimonials.store') }}" class="malcafe-review-form" style="padding: 34px;">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 sb-mb-20">
                            <label class="sb-text sb-text-sm">Name</label>
                            <input name="customer_name" class="form-control" placeholder="Your name (optional)" value="{{ old('customer_name') }}">
                        </div>
                        <div class="col-md-5 sb-mb-20">
                            <label class="sb-text sb-text-sm">Privacy</label>
                            <label class="d-flex align-items-center" style="gap: 10px;">
                                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous'))>
                                <span>Submit anonymously</span>
                            </label>
                        </div>
                    </div>
                    <div class="sb-mb-20">
                        <label class="sb-text sb-text-sm d-block">Rating</label>
                        <div class="malcafe-rating">
                            @for ($rating = 5; $rating >= 1; $rating--)
                                <input id="rating-{{ $rating }}" type="radio" name="rating" value="{{ $rating }}" @checked(old('rating', 5) == $rating)>
                                <label for="rating-{{ $rating }}"><i class="fas fa-star"></i></label>
                            @endfor
                        </div>
                    </div>
                    <div class="sb-mb-30">
                        <label class="sb-text sb-text-sm">Testimonial</label>
                        <textarea name="review" rows="5" class="form-control" placeholder="Tell us about your MalCafe experience" required>{{ old('review') }}</textarea>
                    </div>
                    <button class="sb-btn btn-submit" type="submit">
                        <span class="btn-submit__text">Submit review</span>
                        <span class="btn-submit__icon">
                            <img src="{{ asset('assets/frontend/img/ui/icons/submit.svg') }}" alt="" aria-hidden="true">
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="malcafe-action-card sb-mb-30">
                    <div class="malcafe-action-icon sb-mb-30"><i class="fas fa-users"></i></div>
                    <h3 class="sb-mb-15">Community membership</h3>
                    <p class="sb-text">Minimum 10 members unlock free room, discount, and event support.</p>
                    <a href="{{ route('community.index') }}" data-no-swup class="sb-btn sb-btn-2 sb-btn-gray sb-mt-30"><span>Register</span></a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="malcafe-action-card sb-mb-30">
                    <div class="malcafe-action-icon sb-mb-30"><i class="fas fa-calendar-day"></i></div>
                    <h3 class="sb-mb-15">Event package</h3>
                    <p class="sb-text">Host gatherings, workshops, launches, and private dinners with MalCafe support.</p>
                    @php $eventWhatsApp = 'https://wa.me/'.preg_replace('/\D+/', '', $settings->whatsapp ?? '').'?text='.urlencode('Halo MalMin!, saya tertarik dengan event package MalCafe.'); @endphp
                    <a href="{{ $eventWhatsApp }}" target="_blank" data-no-swup class="sb-btn sb-btn-2 sb-btn-gray sb-mt-30"><span>Plan event</span></a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="malcafe-action-card sb-mb-30">
                    <div class="malcafe-action-icon sb-mb-30"><i class="fas fa-handshake"></i></div>
                    <h3 class="sb-mb-15">Partnership</h3>
                    <p class="sb-text">Explore business development, sponsorship, and investor conversations.</p>
                    <a href="{{ route('partnership') }}" data-no-swup class="sb-btn sb-btn-2 sb-btn-gray sb-mt-30"><span>Contact owner</span></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">MalCafe <span>events</span></h2>
                <p class="sb-text">Events are managed from the admin dashboard.</p>
            </div>
        </div>
        <div class="row">
            @forelse ($events as $event)
                @php $interestLink = 'https://wa.me/'.preg_replace('/\D+/', '', $settings->whatsapp ?? '').'?text='.urlencode('Halo MalMin!, saya tertarik dengan event '.$event->title); @endphp
                <div class="col-lg-4">
                    <div class="sb-menu-item sb-mb-30 malcafe-event-card">
                        <div class="sb-cover-frame">
                            <a href="{{ $event->event_url ?: $interestLink }}" target="_blank" data-no-swup>
                                <img src="{{ $event->poster ? \Illuminate\Support\Facades\Storage::url($event->poster) : asset('assets/frontend/img/gallery/'.(($loop->index % 6) + 1).'.jpg') }}" alt="{{ $event->title }}">
                            </a>
                            <div class="sb-badge sb-hot">{{ str_replace('_', ' ', $event->status) }}</div>
                        </div>
                        <div class="sb-card-tp"><h4 class="sb-card-title">{{ $event->title }}</h4></div>
                        <div class="sb-description">
                            <p class="sb-text sb-mb-15">{{ $event->description }}</p>
                            <a href="{{ $interestLink }}" target="_blank" data-no-swup class="malcafe-wa-button">
                                <span class="malcafe-wa-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </span> Ask via WhatsApp</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-12">
                    <p class="sb-text">Events will appear after admin creates them.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Latest <span>news</span></h2>
            </div>
            <div class="sb-right sb-mb-30">
                <a href="{{ route('news.index') }}" data-no-swup class="sb-btn">
                    <span class="sb-icon"><img src="{{ asset('assets/frontend/img/ui/icons/arrow.svg') }}" alt="icon"></span>
                    <span>Read all</span>
                </a>
            </div>
        </div>
        <div class="row">
            @forelse ($newsItems as $news)
                <div class="col-lg-4">
                    <a href="{{ route('news.show', $news) }}" data-no-swup class="sb-menu-item sb-mb-30 malcafe-news-card">
                        <div class="sb-cover-frame">
                            <img src="{{ $news->featured_image ? \Illuminate\Support\Facades\Storage::url($news->featured_image) : asset('assets/frontend/img/blog/'.(($loop->index % 6) + 1).'.jpg') }}" alt="{{ $news->title }}">
                        </div>
                        <div class="sb-card-tp"><h4 class="sb-card-title">{{ $news->title }}</h4></div>
                        <div class="sb-description"><p class="sb-text">{{ $news->caption ?: \Illuminate\Support\Str::limit($news->description ?: $news->content, 120) }}</p></div>
                    </a>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text">News will appear after admin publishes articles.</p></div>
            @endforelse
        </div>
    </div>
</section>

@if ($settings->maps_embed)
    <section class="sb-p-0-90">
        <div class="container">
            <div class="sb-group-title sb-mb-30">
                <div class="sb-left sb-mb-30">
                    <h2 class="sb-mb-30">Find <span>MalCafe</span></h2>
                </div>
            </div>
            <div class="sb-map-frame">
                {!! $settings->maps_embed !!}
            </div>
        </div>
    </section>
@endif
@endsection
