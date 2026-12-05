@extends('admin.layout')

@section('title', $job->exists ? 'Edit Job' : 'Add Job')

@php
    $sections = old('sections', collect($job->sections ?: [['title' => '', 'text' => '', 'items' => []]])
        ->map(fn ($s) => ['title' => $s['title'] ?? '', 'text' => $s['text'] ?? '', 'items' => implode("\n", $s['items'] ?? [])])
        ->all());
@endphp

@section('content')
    <a href="{{ route('admin.jobs.index') }}" class="back"><i class="fal fa-arrow-left"></i> Jobs</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" action="{{ $job->exists ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}">
        @csrf
        @if ($job->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-user-tie"></i> Job</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field">
                                <span>Title</span>
                                <input name="title" value="{{ old('title', $job->title) }}" required maxlength="150" placeholder="Product Designer" />
                            </label>
                            <label class="field">
                                <span>Category</span>
                                <input name="category" value="{{ old('category', $job->category) }}" maxlength="100" placeholder="Design" />
                            </label>
                        </div>
                        <div class="field-row">
                            <label class="field">
                                <span>Type</span>
                                <input name="type" value="{{ old('type', $job->type) }}" required maxlength="50" list="job-types" />
                                <datalist id="job-types"><option value="Full-time"><option value="Part-time"><option value="Remote"><option value="Contract"><option value="Internship"></datalist>
                            </label>
                            <label class="field">
                                <span>Location</span>
                                <input name="location" value="{{ old('location', $job->location) }}" maxlength="100" placeholder="Dhaka, BD" />
                            </label>
                            <label class="field">
                                <span>Level</span>
                                <input name="level" value="{{ old('level', $job->level) }}" maxlength="50" placeholder="Senior" />
                            </label>
                        </div>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/career/</b><input name="slug" value="{{ old('slug', $job->slug) }}" maxlength="160" placeholder="auto" /></div>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-file-alt"></i> Details page</div>
                    <div class="panel-body fields">
                        <div class="repeater" data-repeater="sections">
                            @foreach ($sections as $i => $sec)
                                <div class="repeat-row stacked section-row">
                                    <input name="sections[{{ $i }}][title]" value="{{ $sec['title'] }}" placeholder="Heading" />
                                    <textarea name="sections[{{ $i }}][text]" rows="3" placeholder="Text">{{ $sec['text'] }}</textarea>
                                    <textarea name="sections[{{ $i }}][items]" rows="3" placeholder="List (one per line)">{{ $sec['items'] }}</textarea>
                                    <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-light add-row" data-add-row="sections"><i class="fal fa-plus"></i> Add section</button>
                        <template id="tpl-sections">
                            <div class="repeat-row stacked section-row">
                                <input name="sections[__][title]" placeholder="Heading" />
                                <textarea name="sections[__][text]" rows="3" placeholder="Text"></textarea>
                                <textarea name="sections[__][items]" rows="3" placeholder="List (one per line)"></textarea>
                                <button type="button" class="btn btn-sm btn-danger" data-remove-row title="Remove"><i class="fal fa-times"></i></button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="switch-row">
                            <span>Open</span>
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $job->is_active)) />
                        </label>
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $job->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
