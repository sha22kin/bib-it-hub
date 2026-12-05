@extends('admin.layout')

@section('title', 'Applications')

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div class="actions">@include('admin.partials.search')</div>
        </div>
        @if ($applications->isEmpty())
            <div class="empty"><i class="fal fa-inbox"></i>No applications</div>
        @else
            <table>
                <thead><tr><th>Applicant</th><th class="hide-sm">Position</th><th class="hide-sm">Experience</th><th>Date</th><th></th></tr></thead>
                <tbody>
                @foreach ($applications as $a)
                    <tr @class(['unread' => ! $a->read_at])>
                        <td>
                            <a href="{{ route('admin.applications.show', $a) }}" class="name">{{ $a->name }}</a>
                            <div class="sub">{{ $a->email }}</div>
                        </td>
                        <td class="hide-sm">{{ $a->position }}</td>
                        <td class="hide-sm">{{ $a->experience ?: '—' }}</td>
                        <td>{{ $a->created_at->format('d M Y') }}</td>
                        <td class="actions">
                            @if ($a->cv_path)
                                <a href="{{ route('admin.applications.cv', $a) }}" class="btn btn-sm btn-light" title="Download CV"><i class="fal fa-file-download"></i></a>
                            @endif
                            <a href="{{ route('admin.applications.show', $a) }}" class="btn btn-sm btn-light"><i class="fal fa-eye"></i></a>
                            @include('admin.partials.delete', ['action' => route('admin.applications.destroy', $a)])
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('admin.partials.pager', ['paginator' => $applications])
        @endif
    </div>
@endsection
