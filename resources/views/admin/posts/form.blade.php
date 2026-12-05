@extends('admin.layout')

@section('title', $post->exists ? 'Edit Post' : 'New Post')

@php
    $images = [
        'image' => ['Card image', 'fa-image', $post->imageUrl(), 'Use default image'],
        'cover' => ['Big image', 'fa-image-polaroid', \App\Models\BlogPost::fileUrl($post->cover), 'Use card image'],
        'gallery_1' => ['Gallery image 1', 'fa-images', \App\Models\BlogPost::fileUrl($post->gallery_1), 'Remove'],
        'gallery_2' => ['Gallery image 2', 'fa-images', \App\Models\BlogPost::fileUrl($post->gallery_2), 'Remove'],
    ];
@endphp

@section('content')
    <script src="{{ asset('admin-assets/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('admin-assets/editor.js') }}?v={{ filemtime(public_path('admin-assets/editor.js')) }}" defer></script>
    <a href="{{ route('admin.posts.index') }}" class="back"><i class="fal fa-arrow-left"></i> Blog</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf
        @if ($post->exists) @method('PUT') @endif

        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-pen"></i> Post</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Title</span>
                            <input name="title" value="{{ old('title', $post->title) }}" required maxlength="200" />
                        </label>
                        <div class="field-row">
                            @include('admin.partials.category-select', ['type' => 'blog', 'value' => $post->category])
                            <label class="field">
                                <span>Tags</span>
                                <input name="tags" value="{{ old('tags', implode(', ', $post->tags ?? [])) }}" maxlength="500" placeholder="Design, SaaS" />
                            </label>
                        </div>
                        <label class="field">
                            <span>Short text</span>
                            <textarea name="excerpt" rows="2" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
                        </label>
                        <label class="field">
                            <span>URL</span>
                            <div class="input-prefix"><b>/blog/</b><input name="slug" value="{{ old('slug', $post->slug) }}" maxlength="160" placeholder="auto" /></div>
                        </label>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-align-left"></i> Content</div>
                    <div class="panel-body fields">
                        @php $bodyHtml = old('body') !== null ? \App\Support\HtmlSanitizer::clean(old('body')) : $post->editorHtml(); @endphp
                        <textarea name="body" class="rte" data-rte data-upload="{{ route('admin.posts.upload-image') }}"
                                  data-base="{{ asset('admin-assets/tinymce') }}" rows="18">{{ $bodyHtml }}</textarea>
                        <div class="hint">
                            Quote with author: last quote line <code>-- Name</code>.
                            <i class="fal fa-images"></i> button puts the two gallery images there (otherwise they go at the end).
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><i class="fal fa-user-edit"></i> Author</div>
                    <div class="panel-body fields">
                        <div class="field-row">
                            <label class="field"><span>Name</span><input name="author_name" value="{{ old('author_name', $post->author_name) }}" maxlength="100" /></label>
                            <label class="field"><span>Role</span><input name="author_role" value="{{ old('author_role', $post->author_role) }}" maxlength="100" placeholder="Founder & CEO" /></label>
                        </div>
                        <label class="field">
                            <span>Bio</span>
                            <textarea name="author_bio" rows="2" maxlength="1000">{{ old('author_bio', $post->author_bio) }}</textarea>
                        </label>
                        <div class="current-file">
                            <img src="{{ $post->avatarUrl() }}" alt="" class="avatar-img" data-preview="author_avatar" />
                            <input type="file" name="author_avatar" accept=".png,.jpg,.jpeg,.webp" data-preview-input="author_avatar" />
                            @if ($post->author_avatar)
                                <label><input type="checkbox" name="remove_author_avatar" value="1" /> Remove</label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="switch-row">
                            <span>Published</span>
                            <input type="checkbox" name="is_active" value="1" class="switch" @checked(old('is_active', $post->is_active)) />
                        </label>
                        <label class="switch-row">
                            <span>Featured</span>
                            <input type="checkbox" name="is_featured" value="1" class="switch" @checked(old('is_featured', $post->is_featured)) />
                        </label>
                        <label class="field">
                            <span>Date</span>
                            <input type="date" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d')) }}" />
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
                            @if ($post->$field)
                                <label class="current-file"><input type="checkbox" name="remove_{{ $field }}" value="1" /> {{ $removeLabel }}</label>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
@endsection
