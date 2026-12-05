{{-- Success / error message for a form. Only rendered after a submit, so the page looks exactly like the template until then. --}}
@if (session('status_'.$bag))
    <p id="{{ $bag }}-status" style="margin: 0 0 20px; color: #1a9f53; font-weight: 500;">{{ session('status_'.$bag) }}</p>
@elseif ($errors->{$bag}->any())
    <div id="{{ $bag }}-status" style="margin: 0 0 20px; color: #e5484d; font-weight: 500;">
        @foreach ($errors->{$bag}->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
