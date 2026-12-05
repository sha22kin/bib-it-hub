@extends('admin.layout')

@php [$heading, $label, $items] = \App\Models\Category::TYPES[$type]; @endphp

@section('title', $heading)

@section('content')
    @if ($errors->any())
        <div class="flash error">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <div class="form-layout">
        <div class="form-main">
            <div class="panel">
                @if ($categories->isEmpty())
                    <div class="empty"><i class="fal fa-tags"></i>No categories yet</div>
                @else
                    <table>
                        <thead><tr><th style="width: 70px">#</th><th>Name</th><th>{{ ucfirst($items) }}</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($categories as $c)
                            @php $used = $counts[$c->name] ?? 0; @endphp
                            <tr>
                                <td>{{ $c->sort_order }}</td>
                                <td><a href="{{ route('admin.categories.edit', [$type, $c]) }}" class="name">{{ $c->name }}</a></td>
                                <td><span class="badge {{ $used ? 'info' : 'muted' }}">{{ $used }}</span></td>
                                <td class="actions">
                                    @if ($type === 'blog' && $used)
                                        <a href="{{ route('blog', ['category' => $c->name]) }}" target="_blank" class="btn btn-sm btn-light" title="View on site"><i class="fal fa-eye"></i></a>
                                    @endif
                                    <a href="{{ route('admin.categories.edit', [$type, $c]) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                                    @include('admin.partials.delete', ['action' => route('admin.categories.destroy', [$type, $c]), 'confirm' => 'Delete this category?'])
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div class="form-side">
            <div class="panel">
                <div class="panel-head"><i class="fal fa-plus"></i> Add {{ strtolower($label) }} category</div>
                <form method="POST" action="{{ route('admin.categories.store', $type) }}" class="panel-body fields">
                    @csrf
                    <label class="field">
                        <span>Name</span>
                        <input name="name" value="{{ old('name') }}" required maxlength="100" autofocus />
                    </label>
                    <label class="field">
                        <span>Order</span>
                        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $new->sort_order) }}" />
                    </label>
                    <button class="btn w-full"><i class="fal fa-plus"></i> Add</button>
                </form>
            </div>
        </div>
    </div>
@endsection
