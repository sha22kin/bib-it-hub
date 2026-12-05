{{-- Compact card for the home sliders: image, badge, name, arrow. No description. --}}
<a class="showcase-card" href="{{ $url }}">
   <span class="showcase-card__img">
      <img src="{{ $image }}" alt="{{ $name }}" loading="lazy" />
      @if ($badge)<span class="showcase-card__badge">{{ $badge }}</span>@endif
   </span>
   <span class="showcase-card__body">
      <span class="showcase-card__title">{{ $name }}</span>
      <span class="showcase-card__arrow"><i class="far fa-arrow-right"></i></span>
   </span>
</a>
