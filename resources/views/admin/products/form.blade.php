@extends('admin.layout')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@php
    $features = old('features', $product->features ?: [['title' => '', 'text' => '']]);
    $images = [
        'image' => ['Main image (card & details)', 'fa-image', $product->imageUrl(), 'Use default image'],
        'gallery_1' => ['Screenshot 1', 'fa-images', \App\Models\Product::fileUrl($product->gallery_1), 'Remove'],
        'gallery_2' => ['Screenshot 2', 'fa-images', \App\Models\Product::fileUrl($product->gallery_2), 'Remove'],
    ];
@endphp

@section('content')
    <a href="{{ route('admin.products.index') }}" class="back"><i class="fal fa-arrow-left"></i> Products</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cubes"></i> Card</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Name</span>
                                <input name="name" value="{{ old('name', $product->name) }}" required maxlength="150" placeholder="Smart ERP" />
                            </label>
                            <label class="field">
                                <span>Category</span>
                                <input name="category" value="{{ old('category', $product->category) }}" maxlength="100" placeholder="ERP" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Short text (card)</span>
                            <textarea name="summary" rows="2" maxlength="500">{{ old('summary', $product->summary) }}</textarea>
                        </label>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/products/</b><input name="slug" value="{{ old('slug', $product->slug) }}" maxlength="160" placeholder="auto" /></div>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-file-alt"></i> Details page</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Tagline</span>
                                <input name="tagline" value="{{ old('tagline', $product->tagline) }}" maxlength="200" placeholder="Run your whole business from one dashboard" />
                            </label>
                            <label class="field">
                                <span>Live demo link (optional)</span>
                                <input name="demo_url" value="{{ old('demo_url', $product->demo_url) }}" maxlength="255" placeholder="https://" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Overview (blank line = new paragraph)</span>
                            <textarea name="overview" rows="8">{{ old('overview', $product->overview) }}</textarea>
                        </label>
                        <div class="field">
                            <span>Key features</span>
                            <div class="repeater" data-repeater="features">
                                @foreach ($features as $i => $f)
                                    <div class="repeat-row">
                                        <input name="features[{{ $i }}][title]" value="{{ $f['title'] ?? '' }}" placeholder="Real-time Dashboard" />
                                        <input name="features[{{ $i }}][text]" value="{{ $f['text'] ?? '' }}" placeholder="Short description" />
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="features"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-features">
                                <div class="repeat-row">
                                    <input name="features[__][title]" placeholder="Feature" />
                                    <input name="features[__][text]" placeholder="Short description" />
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
                        </div>
                        <div class="field-row">
                            <label class="field">
                                <span>Modules (one per line)</span>
                                <textarea name="modules" rows="6">{{ old('modules', implode("\n", $product->modules ?? [])) }}</textarea>
                            </label>
                            <label class="field">
                                <span>Ideal for (one per line)</span>
                                <textarea name="ideal_for" rows="6">{{ old('ideal_for', implode("\n", $product->ideal_for ?? [])) }}</textarea>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="switch-row">
                            <span>Show on site</span>
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $product->is_active)) />
                        </label>
                        <label class="switch-row" title="Highlighted across the whole site (header, home, footer, banners). Only one product is featured.">
                            <span>Featured (highlight)</span>
                            <input type="checkbox" name="is_featured" value="1" class="switch" @checked(old('is_featured', $product->is_featured)) />
                        </label>
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>

                @foreach ($images as $field => [$label, $icon, $url, $removeLabel])
                    <div class="panel">
                        <div class="panel-head"><i class="fal {{ $icon }}"></i> {{ $label }}</div>
                        <div class="panel-body fields">
                            <img src="{{ $url ?: '' }}" alt="" @class(['thumb', 'is-empty' => ! $url]) data-preview="{{ $field }}" />
                            <input type="file" name="{{ $field }}" accept=".png,.jpg,.jpeg,.webp" data-preview-input="{{ $field }}" />
                            @if ($product->$field)
                                <label class="current-file"><input type="checkbox" name="remove_{{ $field }}" value="1" /> {{ $removeLabel }}</label>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
@endsection
