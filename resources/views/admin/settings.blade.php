@extends('admin.layout')

@section('title', 'Settings')

@php
    $v = fn ($key) => old($key, $values[$key] ?? '');
    $images = [
        'logo_light' => ['Logo (white)', 'Header and mobile menu, on dark backgrounds', true],
        'logo_dark' => ['Logo (dark)', 'Sticky header and footer, on light backgrounds', false],
        'favicon' => ['Favicon', 'Browser tab icon · PNG or ICO', false],
        'og_image' => ['Share image', 'Shown when a link is shared · 1200×630', false],
    ];
@endphp

@section('content')
    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-globe"></i> General</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Site name</span>
                            <input name="site_name" value="{{ $v('site_name') }}" required maxlength="60" />
                        </label>
                        <label class="field">
                            <span>Description</span>
                            <textarea name="site_description" rows="2" maxlength="255" placeholder="Shown in the footer">{{ $v('site_description') }}</textarea>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-search"></i> SEO</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Meta title</span>
                            <input name="meta_title" value="{{ $v('meta_title') }}" maxlength="120" placeholder="Home page title" />
                        </label>
                        <label class="field">
                            <span>Meta description</span>
                            <textarea name="meta_description" rows="3" maxlength="320">{{ $v('meta_description') }}</textarea>
                        </label>
                        <label class="field">
                            <span>Keywords</span>
                            <input name="meta_keywords" value="{{ $v('meta_keywords') }}" maxlength="255" placeholder="comma, separated" />
                        </label>
                        <div class="field-row">
                            <label class="field">
                                <span>Google Analytics ID</span>
                                <input name="google_analytics" value="{{ $v('google_analytics') }}" maxlength="40" placeholder="G-XXXXXXXXXX" />
                            </label>
                            <label class="field">
                                <span>Google verification code</span>
                                <input name="google_verification" value="{{ $v('google_verification') }}" maxlength="100" />
                            </label>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-address-card"></i> Contact</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Phone</span>
                                <input name="phone" value="{{ $v('phone') }}" maxlength="40" />
                            </label>
                            <label class="field">
                                <span>Email</span>
                                <input type="email" name="email" value="{{ $v('email') }}" maxlength="120" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Address</span>
                            <input name="address" value="{{ $v('address') }}" maxlength="255" />
                        </label>
                        <label class="field">
                            <span>Map link</span>
                            <input type="url" name="map_url" value="{{ $v('map_url') }}" maxlength="255" placeholder="https://maps.google.com/..." />
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-share-alt"></i> Social links</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            @foreach (\App\Support\SiteSettings::SOCIALS as $key => [$label, $icon])
                                <label class="field">
                                    <span><i class="fab {{ $icon }} social-ico"></i> {{ $label }}</span>
                                    <input type="url" name="{{ $key }}" value="{{ $v($key) }}" maxlength="255" placeholder="https://" />
                                </label>
                            @endforeach
                        </div>
                        <p class="hint">Leave empty to hide an icon on the site.</p>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <button class="btn w-full"><i class="fal fa-check"></i> Save settings</button>
                    </div>
                </div>

                @foreach ($images as $key => [$label, $hint, $dark])
                    @php
                        $stored = $values[$key] ?? null;
                        $url = $stored ? app(\App\Support\SiteSettings::class)->fileUrl($stored)
                            : (isset(\App\Support\SiteSettings::DEFAULTS[$key]) ? app(\App\Support\SiteSettings::class)->fileUrl(\App\Support\SiteSettings::DEFAULTS[$key]) : null);
                    @endphp
                    <div class="panel">
                        <div class="panel-head"><i class="fal fa-image"></i> {{ $label }}</div>
                        <div class="panel-body fields">
                            <img src="{{ $url ?: '' }}" alt="" @class(['setting-img', 'is-'.$key, 'on-dark' => $dark, 'is-empty' => ! $url]) data-preview="{{ $key }}" />
                            <input type="file" name="{{ $key }}" accept="{{ $key === 'favicon' ? '.png,.ico,.jpg,.jpeg,.webp' : '.png,.jpg,.jpeg,.webp' }}" data-preview-input="{{ $key }}" />
                            <p class="hint">{{ $hint }}</p>
                            @if ($stored && ! str_starts_with($stored, 'assets/'))
                                <label class="current-file"><input type="checkbox" name="remove_{{ $key }}" value="1" /> {{ $key === 'og_image' ? 'Remove' : 'Use default' }}</label>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
@endsection
