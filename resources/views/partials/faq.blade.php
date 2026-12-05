{{-- FAQ accordion (Home, Services). Questions: Admin → Page content → Services page → FAQ. --}}
@php $faqs = $pc->items('service.faq.items'); @endphp
@if ($faqs)
<section @class(['bib-section', $class ?? ''])>
   <div class="container">
      <div class="row g-5">
         <div class="col-lg-5">
            <span class="bib-tag">{{ $pc->text('service.faq.subtitle') }}</span>
            <h2 class="bib-title">{{ $pc->text('service.faq.title') }}</h2>
            <p class="bib-text">{{ $pc->text('service.faq.text') }}</p>
            @if ($pc->text('service.faq.button'))<a class="bib-btn" href="{{ route('contact') }}">{{ $pc->text('service.faq.button') }}</a>@endif
            <img class="bib-faq__img d-none d-lg-block" src="{{ asset('assets/img/bib/contact.png') }}" alt="" loading="lazy" />
         </div>
         <div class="col-lg-7">
            <div class="bib-faq">
               @foreach ($faqs as $i => $faq)
                  <details class="bib-faq__item" name="faq" @if ($i === 0) open @endif>
                     <summary>{{ $faq['question'] }}<span class="bib-faq__icon"></span></summary>
                     <div class="bib-faq__answer">{{ $faq['answer'] }}</div>
                  </details>
               @endforeach
            </div>
         </div>
      </div>
   </div>
</section>
@endif
