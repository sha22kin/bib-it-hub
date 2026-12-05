{{-- Category picker. Params: $type (blog|service), $value, $required (bool). --}}
@php
    $options = \App\Models\Category::namesFor($type);
    $current = old('category', $value);
@endphp
<label class="field">
    <span>Category</span>
    <select name="category" @required($required ?? false)>
        <option value="">{{ ($required ?? false) ? 'Select a category' : '— None —' }}</option>
        @foreach ($options as $name)
            <option value="{{ $name }}" @selected($current === $name)>{{ $name }}</option>
        @endforeach
        @if ($current && ! in_array($current, $options, true))
            <option value="{{ $current }}" selected>{{ $current }} (not in list)</option>
        @endif
    </select>
</label>
