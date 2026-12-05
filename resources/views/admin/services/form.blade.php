@extends('admin.layout')

@section('title', $service->exists ? 'Edit Service' : 'Add Service')

@php
    $features = old('features', $service->features ?: [['title' => '', 'text' => '']]);
    $faqs = old('faqs', $service->faqs ?: [['question' => '', 'answer' => '']]);
    $process = old('process', $service->process ?: [['title' => '', 'text' => '']]);
@endphp

@section('content')
    <a href="{{ route('admin.services.index') }}" class="back"><i class="fal fa-arrow-left"></i> Services</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if ($service->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-pen"></i> Card</div>
                    <div class="panel-body fields">
                        @include('admin.partials.category-select', ['type' => 'service', 'value' => $service->category, 'required' => true])
                        <label class="field">
                            <span>Title</span>
                            <textarea name="title" rows="2" required maxlength="255" placeholder="Generate, Manage, and Convert Leads">{{ old('title', $service->title) }}</textarea>
                        </label>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/service/</b><input name="slug" value="{{ old('slug', $service->slug) }}" maxlength="120" placeholder="auto" /></div>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-file-alt"></i> Details page</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Service Overview</span>
                            <textarea name="overview" rows="4">{{ old('overview', $service->overview) }}</textarea>
                        </label>

                        <label class="field">
                            <span>What’s Included <small class="muted-sm">— one item per line</small></span>
                            <textarea name="deliverables" rows="6" placeholder="Custom design that matches your brand">{{ old('deliverables', implode(PHP_EOL, $service->deliverables ?? [])) }}</textarea>
                        </label>

                        <div class="field">
                            <span>Why Choose Us</span>
                            <div class="repeater" data-repeater="features">
                                @foreach ($features as $i => $f)
                                    <div class="repeat-row">
                                        <input name="features[{{ $i }}][title]" value="{{ $f['title'] ?? '' }}" placeholder="Product Quality:" />
                                        <input name="features[{{ $i }}][text]" value="{{ $f['text'] ?? '' }}" placeholder="Short description" />
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="features"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-features">
                                <div class="repeat-row">
                                    <input name="features[__][title]" placeholder="Product Quality:" />
                                    <input name="features[__][text]" placeholder="Short description" />
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
                        </div>

                        <label class="field">
                            <span>The Challenge</span>
                            <textarea name="challenge" rows="3">{{ old('challenge', $service->challenge) }}</textarea>
                        </label>

                        <div class="field">
                            <span>How We Work <small class="muted-sm">— steps</small></span>
                            <div class="repeater" data-repeater="process">
                                @foreach ($process as $i => $f)
                                    <div class="repeat-row">
                                        <input name="process[{{ $i }}][title]" value="{{ $f['title'] ?? '' }}" placeholder="Discover" />
                                        <input name="process[{{ $i }}][text]" value="{{ $f['text'] ?? '' }}" placeholder="Short description" />
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="process"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-process">
                                <div class="repeat-row">
                                    <input name="process[__][title]" placeholder="Discover" />
                                    <input name="process[__][text]" placeholder="Short description" />
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
                        </div>

                        <label class="field">
                            <span>Tools &amp; Technologies <small class="muted-sm">— one per line</small></span>
                            <textarea name="technologies" rows="4" placeholder="Laravel">{{ old('technologies', implode(PHP_EOL, $service->technologies ?? [])) }}</textarea>
                        </label>

                        <div class="field">
                            <span>FAQ</span>
                            <div class="repeater" data-repeater="faqs">
                                @foreach ($faqs as $i => $f)
                                    <div class="repeat-row stacked">
                                        <input name="faqs[{{ $i }}][question]" value="{{ $f['question'] ?? '' }}" placeholder="Question" />
                                        <textarea name="faqs[{{ $i }}][answer]" rows="2" placeholder="Answer">{{ $f['answer'] ?? '' }}</textarea>
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="faqs"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-faqs">
                                <div class="repeat-row stacked">
                                    <input name="faqs[__][question]" placeholder="Question" />
                                    <textarea name="faqs[__][answer]" rows="2" placeholder="Answer"></textarea>
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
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
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $service->is_active)) />
                        </label>
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $service->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-icons"></i> Icon</div>
                    <div class="panel-body fields">
                        <div class="icon-grid">
                            @foreach (\App\Models\Service::ICONS as $key => $label)
                                <label class="icon-option" title="{{ $label }}">
                                    <input type="radio" name="icon" value="{{ $key }}" @checked(old('icon', $service->icon) === $key) />
                                    <span>@include('partials.service-icons.'.$key)</span>
                                </label>
                            @endforeach
                        </div>
                        <label class="field">
                            <span>Or upload</span>
                            <input type="file" name="icon_image" accept=".png,.jpg,.jpeg,.webp" />
                        </label>
                        @if ($service->icon_image)
                            <div class="current-file">
                                <img src="{{ $service->iconImageUrl() }}" alt="" class="thumb-sm" />
                                <label><input type="checkbox" name="remove_icon_image" value="1" /> Remove</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-image"></i> Image</div>
                    <div class="panel-body fields">
                        <img src="{{ $service->imageUrl() }}" alt="" class="thumb" data-preview="image" />
                        <input type="file" name="image" accept=".png,.jpg,.jpeg,.webp" data-preview-input="image" />
                        @if ($service->image)
                            <label class="current-file"><input type="checkbox" name="remove_image" value="1" /> Use default image</label>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
