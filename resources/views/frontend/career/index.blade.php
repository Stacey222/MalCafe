@extends('frontend.layouts.app')

@section('title', 'Career - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="sb-banner sb-banner-sm">
    <div class="sb-bg-1"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sb-main-title-frame">
                    <div class="sb-main-title text-center">
                        <span class="sb-suptitle sb-mb-30">MalCafe Career</span>
                        <h1 class="sb-mb-30">Build your career with MalCafe.</h1>
                        <p class="sb-text sb-text-lg sb-mb-30">Join a warm team that serves coffee, meals, and community experiences with care.</p>
                        <div class="sb-breadcrumb">
                            <ul class="sb-breadcrumbs">
                                <li><a href="{{ route('home') }}" data-no-swup>Home</a></li>
                                <li><a>Career</a></li>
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
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="sb-group-title sb-mb-30">
            <div class="sb-left sb-mb-30">
                <h2 class="sb-mb-30">All Available <span>Roles</span></h2>
                <p class="sb-text">Only active vacancies from the admin dashboard are shown here.</p>
            </div>
        </div>

        <div class="malcafe-career-panel sb-mb-60" style="padding: 30px;">
            <div class="d-none d-lg-grid" style="display:grid; grid-template-columns: 1.4fr 1fr 1fr 1fr .7fr; gap: 20px; padding: 0 0 16px; border-bottom: 1px solid #eee;">
                <strong>Job Title</strong><strong>Department</strong><strong>Location</strong><strong>Employment Type</strong><strong>Work Type</strong>
            </div>
            @forelse ($careers as $career)
                <details class="malcafe-role-card sb-mt-20">
                    <summary style="cursor:pointer; list-style:none;">
                        <div class="d-lg-grid align-items-center" style="grid-template-columns: 1.4fr 1fr 1fr 1fr .7fr; gap: 20px;">
                            <strong>{{ ucfirst($career->title) }}</strong>
                            <span>{{ $career->department ?: 'Operations' }}</span>
                            <span>{{ $career->location ?: 'MalCafe' }}</span>
                            <span>{{ $career->employment_type ?: 'Full-time' }}</span>
                            <span class="badge" style="background:#F5C332; color:#231E41;">{{ $career->work_type ?: 'On-site' }}</span>
                        </div>
                    </summary>
                    <div class="pt-4 mt-4" style="border-top:1px solid #eee;">
                        <h3 class="sb-mb-15">{{ ucfirst($career->title) }}</h3>
                        <p class="sb-text sb-mb-20">{{ $career->description }}</p>
                        @if ($career->requirements)
                            <h4 class="sb-mb-10">Requirements</h4>
                            <p class="sb-text sb-mb-20" style="white-space:pre-line;">{{ $career->requirements }}</p>
                        @endif
                        <p class="sb-text sb-mb-20"><strong>How to apply:</strong> Select this role in the application form below and upload your 3x4 photo plus CV.</p>
                        <a href="#career-apply" data-no-swup class="sb-btn"><span>Apply Now</span></a>
                    </div>
                </details>
            @empty
                <div class="text-center py-5">
                    <h3 class="sb-mb-15">No open roles right now.</h3>
                    <p class="sb-text">Please check back later for new MalCafe opportunities.</p>
                </div>
            @endforelse
        </div>

        <div id="career-apply" class="row justify-content-center">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('career.apply') }}" enctype="multipart/form-data" class="malcafe-review-form" style="padding: 34px;">
                    @csrf
                    <h2 class="sb-mb-20">Send Your CV</h2>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <select name="career_id" class="form-control">
                                <option value="">General application</option>
                                @foreach ($careers as $career)
                                    <option value="{{ $career->id }}">{{ ucfirst($career->title) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group"><input name="name" class="form-control" placeholder="Name" required></div>
                        <div class="col-md-6 form-group"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-6 form-group"><input name="phone" class="form-control" placeholder="WhatsApp number" required></div>
                        <div class="col-12 form-group"><textarea name="message" rows="4" class="form-control" placeholder="Short message"></textarea></div>
                        <div class="col-md-6 form-group"><label>3x4 photo</label><input type="file" name="photo_path" accept=".jpg,.jpeg,.png" class="form-control-file" required></div>
                        <div class="col-md-6 form-group"><label>CV</label><input type="file" name="cv_path" accept=".pdf,.jpg,.jpeg,.png" class="form-control-file" required></div>
                    </div>
                    <button class="sb-btn btn-submit" type="submit">
                        <span class="btn-submit__text">Apply Now</span>
                        <span class="btn-submit__icon">
                            <img src="{{ asset('assets/frontend/img/ui/icons/submit.svg') }}" alt="" aria-hidden="true">
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
