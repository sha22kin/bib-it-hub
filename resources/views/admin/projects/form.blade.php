@extends('admin.layout')

@section('title', $project->exists ? 'Edit Project' : 'Add Project')

@php
    $points = old('points', $project->points ?: ['']);
    $images = [
        'image' => ['Main image', 'fa-image', $project->imageUrl(), 'Use default image'],
        'logo' => ['Client logo', 'fa-copyright', \App\Models\Project::fileUrl($project->logo), 'Remove logo'],
        'gallery_1' => ['Gallery image 1', 'fa-images', \App\Models\Project::fileUrl($project->gallery_1), 'Remove'],
        'gallery_2' => ['Gallery image 2', 'fa-images', \App\Models\Project::fileUrl($project->gallery_2), 'Remove'],
    ];
@endphp

@section('content')
    <a href="{{ route('admin.projects.index') }}" class="back"><i class="fal fa-arrow-left"></i> Projects</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if ($project->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-briefcase"></i> Card</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Title</span>
                                <input name="title" value="{{ old('title', $project->title) }}" required maxlength="150" placeholder="Sales Dashboard" />
                            </label>
                            <label class="field">
                                <span>Category</span>
                                <input name="category" value="{{ old('category', $project->category) }}" maxlength="100" placeholder="Data Analytics" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Short text</span>
                            <textarea name="summary" rows="2" maxlength="500">{{ old('summary', $project->summary) }}</textarea>
                        </label>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/project/</b><input name="slug" value="{{ old('slug', $project->slug) }}" maxlength="160" placeholder="auto" /></div>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-file-alt"></i> Details page</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Client</span>
                                <input name="client" value="{{ old('client', $project->client) }}" maxlength="100" />
                            </label>
                            <label class="field">
                                <span>Website</span>
                                <input name="url" value="{{ old('url', $project->url) }}" maxlength="255" placeholder="https://" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Overview</span>
                            <textarea name="overview" rows="4">{{ old('overview', $project->overview) }}</textarea>
                        </label>
                        <div class="field">
                            <span>Project Overview list</span>
                            <div class="repeater" data-repeater="points">
                                @foreach ($points as $i => $point)
                                    <div class="repeat-row single">
                                        <input name="points[{{ $i }}]" value="{{ $point }}" />
                                        <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-light add-row" data-add-row="points"><i class="fal fa-plus"></i> Add</button>
                            <template id="tpl-points">
                                <div class="repeat-row single">
                                    <input name="points[__]" />
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            </template>
                        </div>
                        <label class="field">
                            <span>The Solution</span>
                            <textarea name="solution" rows="4">{{ old('solution', $project->solution) }}</textarea>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="switch-row">
                            <span>Show on site</span>
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $project->is_active)) />
                        </label>
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $project->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>

                @foreach ($images as $field => [$label, $icon, $url, $removeLabel])
                    <div class="panel">
                        <div class="panel-head"><i class="fal {{ $icon }}"></i> {{ $label }}</div>
                        <div class="panel-body fields">
                            <img src="{{ $url ?: '' }}" alt="" @class(['thumb', 'contain' => $field === 'logo', 'is-empty' => ! $url]) data-preview="{{ $field }}" />
                            <input type="file" name="{{ $field }}" accept=".png,.jpg,.jpeg,.webp{{ $field === 'logo' ? ',.svg' : '' }}" data-preview-input="{{ $field }}" />
                            @if ($project->$field)
                                <label class="current-file"><input type="checkbox" name="remove_{{ $field }}" value="1" /> {{ $removeLabel }}</label>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
@endsection
