{{-- Shown when there are no open jobs. --}}
<div class="bib-empty">
   <span class="bib-empty__icon"><i class="fas fa-briefcase"></i></span>
   <h3>No open positions right now</h3>
   <p>We are always happy to meet talented developers, designers and marketers. Send us a short introduction and your CV — we will contact you when a matching role opens.</p>
   <a class="bib-btn" href="{{ $site->email ? 'mailto:'.$site->email.'?subject='.rawurlencode('Job application') : route('contact') }}">Send Your CV</a>
</div>
