@extends('frontend.layouts.app')

@section('title', 'Community - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-30">Community</span>
                        <h1 class="sb-mb-30">Register your community.</h1>
                        <p class="sb-text sb-text-lg sb-mb-30">Minimum 10 members. Benefits include free room, discount, and event support.</p>
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li><a href="{{ route('home') }}" data-no-swup>Home</a></li>
                                <li><a>Community</a></li>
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
            <div class="col-lg-5 sb-mb-30">
                <h2 class="sb-mb-30">Benefits for your group</h2>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @foreach (['Free room for selected gatherings', 'Member discount programs', 'Event support and promotion'] as $benefit)
                    <div class="malcafe-modern-card sb-mb-15" style="padding: 18px 22px;"><i class="fas fa-check-circle mr-2" style="color:#F5C332;"></i>{{ $benefit }}</div>
                @endforeach
            </div>
            <div class="col-lg-7 sb-mb-30">
                <form method="POST" action="{{ route('community.store') }}" class="malcafe-modern-card" style="padding: 30px;">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group"><input name="community_name" value="{{ old('community_name') }}" class="form-control" placeholder="Community name" required></div>
                        <div class="col-md-6 form-group"><input name="leader_name" value="{{ old('leader_name') }}" class="form-control" placeholder="Leader/admin name" required></div>
                        <div class="col-md-6 form-group"><input name="leader_whatsapp" value="{{ old('leader_whatsapp') }}" class="form-control" placeholder="Leader WhatsApp" required></div>
                        <div class="col-md-6 form-group"><input type="number" min="10" name="total_members" value="{{ old('total_members', 10) }}" class="form-control" placeholder="Total members" required></div>
                        <div class="col-12 form-group"><textarea name="description" rows="4" class="form-control" placeholder="Community description">{{ old('description') }}</textarea></div>
                    </div>
                    <button class="sb-btn btn-submit" type="submit">
                        <span class="btn-submit__text">Submit registration</span>
                        <span class="btn-submit__icon">
                            <img src="{{ asset('assets/frontend/img/ui/icons/submit.svg') }}" alt="" aria-hidden="true">
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="sb-p-0-90">
    <div class="container">
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">Approved <span>communities</span></h2>
            </div>
        </div>
        <div class="row">
            @forelse ($communities as $community)
                <div class="col-lg-4 col-md-6">
                    <div class="malcafe-community-card sb-mb-30">
                        <span class="sb-suptitle sb-mb-15">{{ $community->total_members }} members</span>
                        <h3 class="sb-mb-10">{{ $community->community_name }}</h3>
                        <p class="sb-text sb-text-sm sb-mb-15">Leader: {{ $community->leader_name }}</p>
                        <p class="sb-text">{{ $community->description }}</p>
                    </div>
                </div>
            @empty
                <div class="col-lg-12"><p class="sb-text text-center">Approved communities will appear here.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
