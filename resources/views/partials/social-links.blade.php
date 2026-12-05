@foreach ($site->socials() as [$url, $icon, $label])
<a href="{{ $url }}" target="_blank" rel="noopener" title="{{ $label }}"><i class="fab {{ $icon }}"></i></a>
@endforeach
