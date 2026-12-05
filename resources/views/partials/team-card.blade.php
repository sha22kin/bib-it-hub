{{-- Team card from the template. Needs $member, $loop, $about (bool) --}}
<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 {{ $about ? 'mb-50 tp-team-border-right' : 'mb-70' }} tp-border-after-{{ $loop->index % 4 + 1 }} team-inner-border-right">
   <div class="tp-team-item text-center tp-team-inner-title-color z-index">
      <div class="tp-team-img">
         <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" />
      </div>
      <div class="tp-team-content">
         <h4 class="tp-team-title-sm"><a href="{{ route('team.show', $member) }}">{{ $member->name }} </a></h4>
         <span>{{ $member->position }} </span>
      </div>
      @if ($links = $member->socialLinks())
         <div class="tp-team-social">
            @foreach ($links as [$href, $icon, $color])
               <a class="icon-color-{{ $color }}" href="{{ $href }}" @if ($href !== '#') target="_blank" rel="noopener" @endif>
                  <i class="fab {{ $icon }}"></i>
                  <span></span>
               </a>
            @endforeach
         </div>
      @endif
   </div>
</div>
