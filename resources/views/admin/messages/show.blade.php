@extends('admin.layout')

@section('title', 'Message')

@section('action')
    <a href="mailto:{{ $message->email }}" class="btn"><i class="fal fa-reply"></i><span class="label">Reply</span></a>
@endsection

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="back"><i class="fal fa-arrow-left"></i> Messages</a>
    <div class="panel">
        <div class="panel-head"><i class="fal fa-envelope-open"></i> {{ $message->name }}
            <div class="actions">@include('admin.partials.delete', ['action' => route('admin.messages.destroy', $message)])</div>
        </div>
        <dl class="details">
            <dt>Email</dt><dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
            <dt>Phone</dt><dd><a href="tel:{{ $message->phone }}">{{ $message->phone }}</a></dd>
            <dt>Inquiry</dt><dd>{{ $message->inquiry ?: '—' }}</dd>
            <dt>Received</dt><dd>{{ $message->created_at->format('d M Y, h:i A') }}</dd>
        </dl>
        <div class="message-body">{{ $message->message }}</div>
    </div>
@endsection
