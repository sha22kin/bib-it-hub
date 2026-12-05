@extends('admin.layout')

@section('title', 'Services')

@section('action')
    <a href="{{ route('admin.services.create') }}" class="btn"><i class="fal fa-plus"></i><span class="label">Add Service</span></a>
@endsection

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions"><a href="{{ route('service') }}" target="_blank" class="btn btn-sm btn-light"><i class="fal fa-external-link"></i> View page</a></div>
        </div>
        @if ($services->isEmpty())
            <div class="empty"><i class="fal fa-layer-group"></i>No services</div>
        @else
            <table>
                <thead><tr><th style="width: 70px">#</th><th>Service</th><th class="hide-sm">Title</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($services as $s)
                    <tr>
                        <td>{{ $s->sort_order }}</td>
                        <td>
                            <div class="service-cell">
                                <span class="service-icon">
                                    @if ($s->iconImageUrl()) <img src="{{ $s->iconImageUrl() }}" alt="" /> @else @include('partials.service-icons.'.$s->icon) @endif
                                </span>
                                <div>
                                    <a href="{{ route('admin.services.edit', $s) }}" class="name">{{ $s->category }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="hide-sm"><div class="clip">{{ $s->title }}</div></td>
                        <td><span class="badge {{ $s->is_active ? 'ok' : 'muted' }}">{{ $s->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td class="actions">
                            @if ($s->is_active)
                                <a href="{{ route('service.show', $s) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fal fa-eye"></i></a>
                            @endif
                            <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-light" title="Edit"><i class="fal fa-pen"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.services.destroy', $s), 'confirm' => 'Delete this service?'])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
