@extends('admin.layout')

@php [$heading, $label, $items] = \App\Models\Category::TYPES[$type]; @endphp

@section('title', 'Edit category')

@section('content')
    <a href="{{ route('admin.categories.index', $type) }}" class="back"><i class="fal fa-arrow-left"></i> {{ $heading }}</a>

    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" action="{{ route('admin.categories.update', [$type, $category]) }}">
        @csrf
        @method('PUT')
        <div class="form-layout">
            <div class="form-main">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-tag"></i> {{ $label }} category</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Name</span>
                            <input name="name" value="{{ old('name', $category->name) }}" required maxlength="100" />
                        </label>
                        <label class="field">
                            <span>Slug</span>
                            <input name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120" placeholder="auto" />
                        </label>
                        @if ($used)
                            <p class="hint">Used by {{ $used }} {{ $items }}. Renaming updates them too.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-side">
                <div class="panel">
                    <div class="panel-head"><i class="fal fa-cog"></i> Publish</div>
                    <div class="panel-body fields">
                        <label class="field">
                            <span>Order</span>
                            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order) }}" />
                        </label>
                        <button class="btn w-full"><i class="fal fa-check"></i> Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
