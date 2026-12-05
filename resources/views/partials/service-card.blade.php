{{-- One service card: Services page grid, or $bare = true for the home slider. Icon: uploaded icon image, else a Font Awesome icon picked by name. --}}
@php
    $faIcons = [
        'erp' => 'fa-industry', 'commerce' => 'fa-shopping-cart', 'website' => 'fa-laptop-code', 'web' => 'fa-laptop-code',
        'software' => 'fa-code', 'mobile' => 'fa-mobile-alt', 'app' => 'fa-mobile-alt',
        'ui' => 'fa-pencil-ruler', 'design' => 'fa-pencil-ruler', 'marketing' => 'fa-bullhorn',
        'seo' => 'fa-search', 'cloud' => 'fa-cloud', 'support' => 'fa-headset',
    ];
    $fa = collect($faIcons)->first(fn ($icon, $word) => str_contains(strtolower($service->slug), $word)) ?? 'fa-layer-group';
    $index = $index ?? $loop->index;
    $bare = $bare ?? false;
    $summary = \Illuminate\Support\Str::limit(strtok((string) $service->overview, "\n"), 130, preserveWords: true);
@endphp
@unless ($bare)
<div class="col-xl-3 col-lg-4 col-md-6 mb-30 wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="{{ ['.2s', '.4s', '.6s', '.8s'][$index % 4] }}">
@endunless
   <a class="service-card service-card--{{ $index % 7 }}" href="{{ route('service.show', $service) }}">
      <span class="service-card__icon">
         @if ($service->iconImageUrl())
            <img src="{{ $service->iconImageUrl() }}" alt="" />
         @else
            <i class="fas {{ $fa }}"></i>
         @endif
      </span>
      <span class="service-card__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
      <h4 class="service-card__title">{{ $service->category }}</h4>
      <p class="service-card__text">{{ $summary }}</p>
      <span class="service-card__link">Learn More <i class="far fa-arrow-right"></i></span>
   </a>
@unless ($bare)
</div>
@endunless
