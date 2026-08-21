@extends('frontend.layouts.app')

@section('title', 'Partnership - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"><div></div></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-30">Kolaborasi</span>
                        <h1 class="sb-mb-30">MalCafe <span>Partnership</span></h1>
                        <p class="sb-text sb-text-lg sb-mb-30">MalCafe is open for collaborations with brands, communities, creators, events, and UMKM.</p>
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li><a href="{{ route('home') }}" data-no-swup>Home</a></li>
                                <li><a>Partnership</a></li>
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
        <div class="row align-items-center">
            <div class="col-lg-6 sb-mb-30">
                @if ($featuredPartnership)
                    <img src="{{ $featuredPartnership->campaignImageUrl() ?: $featuredPartnership->logoUrl() ?: asset('assets/frontend/img/gallery/1.jpg') }}" alt="{{ $featuredPartnership->partner_name }}" class="malcafe-mission-img">
                @else
                    <img src="{{ asset('assets/frontend/img/gallery/1.jpg') }}" alt="MalCafe collaboration" class="malcafe-mission-img">
                @endif
            </div>
            <div class="col-lg-6 sb-mb-30">
                <span class="sb-suptitle sb-mb-20">Main collaboration</span>
                <h2 class="sb-mb-30">{{ $featuredPartnership?->partner_name ?? 'Featured Collaboration' }}</h2>
                <p class="sb-text sb-text-lg sb-mb-30">{{ $featuredPartnership?->description ?? 'A featured MalCafe collaboration will appear here after admin marks one partnership as Main Collaboration.' }}</p>
                <a href="{{ $whatsappLink }}" target="_blank" data-no-swup class="sb-btn">
                    <span class="sb-icon"><i class="fab fa-whatsapp"></i></span>
                    <span>Contact owner</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-60">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Collaboration <span>partners</span></h2>
            </div>
        </div>
        <div class="row">
            @forelse ($partnerships as $partnership)
                <div class="col-lg-4 col-md-6">
                    <div class="malcafe-partner-card sb-mb-30">
                        @if ($partnership->logoUrl())
                            <img src="{{ $partnership->logoUrl() }}" alt="{{ $partnership->partner_name }}" style="height:54px; max-width:160px; object-fit:contain;" class="sb-mb-20">
                        @endif
                        @if ($partnership->campaignImageUrl())
                            <img src="{{ $partnership->campaignImageUrl() }}" alt="{{ $partnership->partner_name }}" style="width:100%; height:190px; object-fit:cover; border-radius:18px;" class="sb-mb-20">
                        @endif
                        <span class="badge" style="background:#F5C332;color:#231E41;">{{ $partnership->partner_type }}</span>
                        <h3 class="sb-mt-20 sb-mb-10">{{ $partnership->partner_name }}</h3>
                        <p class="sb-text">{{ $partnership->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-lg-12">
                    <div class="malcafe-modern-card text-center" style="padding: 34px;">
                        <h3 class="sb-mb-15">No published partnerships yet.</h3>
                        <p class="sb-text">Admin can add collaborations from the dashboard.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="sb-p-0-90">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <form method="POST" action="{{ route('partnership.inquiry.store') }}" enctype="multipart/form-data" class="malcafe-partnership-form" style="padding: 36px;">
                    @csrf
                    <div class="text-center sb-mb-30">
                        <span class="sb-suptitle sb-mb-15">Ajukan Kolaborasi</span>
                        <h2 class="sb-mb-20">Let’s Collaborate with MalCafe</h2>
                        <p class="sb-text">MalCafe is open for collaboration with brands, events, communities, creators, and UMKM.</p>
                    </div>
                    @if (session('partnership_success'))
                        <div class="alert alert-success">{{ session('partnership_success') }}</div>
                    @endif
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <input name="full_name" value="{{ old('full_name') }}" class="form-control" placeholder="Full Name / Nama Lengkap" required></div>
                        <div class="col-md-6 form-group">
                            <input name="organization_name" value="{{ old('organization_name') }}" class="form-control" placeholder="Brand / Community / Company Name" required></div>
                        <div class="col-md-6 form-group">
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-6 form-group">
                            <input name="whatsapp" value="{{ old('whatsapp') }}" class="form-control" placeholder="WhatsApp Number" required></div>
                        <div class="col-md-6 form-group">
                            <select name="partnership_type" class="form-control" required>
                                @foreach (['Brand Collaboration','Community Event','Creator Partnership','Product Campaign','UMKM Collaboration','Other'] as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <input name="proposal_title" value="{{ old('proposal_title') }}" class="form-control" placeholder="Proposal Title" required></div>
                        <div class="col-12 form-group">
                            <textarea name="description" rows="5" class="form-control" placeholder="Short Description / Collaboration Idea" required>{{ old('description') }}</textarea></div>
                        <div class="col-md-6 form-group">
                            <input type="url" name="link" value="{{ old('link') }}" class="form-control" placeholder="Instagram / Website Link (optional)"></div>
                        <div class="col-md-6 form-group">
                            <input type="file" name="proposal_file" class="form-control-file"><small class="form-text text-muted">Optional proposal file, max 2048KB.</small></div>
                    </div>
                    <div class="col-12 d-flex justify-content-center mt-4">
                        <button class="sb-btn btn-submit" type="submit">
                            <span class="btn-submit__icon">
                                <img src="{{ asset('assets/frontend/img/ui/icons/upload.svg') }}" alt="" aria-hidden="true">
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
