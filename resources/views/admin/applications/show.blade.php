@extends('admin.layout')

@section('title', 'Application')

@section('action')
    @if ($application->cv_path)
        <a href="{{ route('admin.applications.cv', $application) }}" class="btn"><i class="fal fa-file-download"></i><span class="label">Download CV</span></a>
    @endif
@endsection

@section('content')
    <a href="{{ route('admin.applications.index') }}" class="back"><i class="fal fa-arrow-left"></i> Applications</a>
    <div class="panel">
        <div class="panel-head"><i class="fal fa-user"></i> {{ $application->name }}
            <div class="actions">@include('admin.partials.delete', ['action' => route('admin.applications.destroy', $application)])</div>
        </div>
        <dl class="details">
            <dt>Position</dt><dd>{{ $application->position }}</dd>
            <dt>Email</dt><dd><a href="mailto:{{ $application->email }}">{{ $application->email }}</a></dd>
            <dt>Phone</dt><dd><a href="tel:{{ $application->phone }}">{{ $application->phone }}</a></dd>
            <dt>Address</dt><dd>{{ $application->address }}</dd>
            <dt>LinkedIn</dt><dd>{{ $application->linkedin }}</dd>
            <dt>Website</dt><dd>{{ $application->website }}</dd>
            <dt>Experience</dt><dd>{{ $application->experience ?: '—' }}</dd>
            <dt>Expected salary</dt><dd>{{ $application->expected_salary }}</dd>
            <dt>US work authorized</dt><dd><span class="badge {{ $application->work_authorized ? 'ok' : 'muted' }}">{{ $application->work_authorized ? 'Yes' : 'No' }}</span></dd>
            <dt>Needs sponsorship</dt><dd><span class="badge {{ $application->needs_sponsorship ? 'warn' : 'muted' }}">{{ $application->needs_sponsorship ? 'Yes' : 'No' }}</span></dd>
            <dt>Received</dt><dd>{{ $application->created_at->format('d M Y, h:i A') }}</dd>
        </dl>
        <div class="message-body">{{ $application->note }}</div>
    </div>
@endsection
