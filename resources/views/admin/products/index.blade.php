@extends('admin.layout')

@section('title', 'Products')

@section('action')
    <a href="{{ route('admin.products.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">Add Product</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions"><a href="{{ route('products') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View page</a></div>
        </div>
        @if ($products->isEmpty())
            <div class="empty"><i class="fal fa-cubes"></i>No products</div>
        @else
            <table>
                <thead><tr><th style="width: 70px">#</th><th>Product</th><th class="hide-sm">Category</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($products as $p)
                    <tr>
                        <td>{{ $p->sort_order }}</td>
                        <td>
                            <div class="service-cell">
                                <img src="{{ $p->imageUrl() }}" alt="" class="project-thumb" />
                                <div>
                                    <a href="{{ route('admin.products.edit', $p) }}" class="name">{{ $p->name }}</a>
                                    @if ($p->tagline)<div class="muted-sm">{{ $p->tagline }}</div>@endif
                                </div>
                            </div>
                        </td>
                        <td class="hide-sm">{{ $p->category ?: '—' }}</td>
                        <td><span class="badge {{ $p->is_active ? 'ok' : 'muted' }}">{{ $p->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="actions">
                            @if ($p->is_active)
                                <a href="{{ route('products.show', $p) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.products.destroy', $p), 'confirm' => 'Delete this product?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
