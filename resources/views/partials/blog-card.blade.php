{{-- Blog card from the template. Needs $post --}}
<div class="tp-blog-item">
   <div class="tp-blog-thumb fix">
      <a href="{{ route('blog.show', $post) }}"><img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" /></a>
   </div>
   <div class="tp-blog-content">
      <div class="tp-blog-meta d-flex align-items-center">
         @if ($post->category)
            <div class="tp-blog-category category-color-1">
               <span>{{ $post->category }} </span>
            </div>
         @endif
         <div class="tp-blog-date">
            <span>{{ $post->dateLabel() }} </span>
         </div>
      </div>
      <div class="tp-blog-title-box">
         <a class="tp-blog-title-sm" href="{{ route('blog.show', $post) }}">{{ $post->title }} </a>
      </div>
      @if ($post->author_name)
         <div class="tp-blog-author-info-box d-flex align-items-center">
            <div class="tp-blog-avata">
               <img src="{{ $post->avatarUrl() }}" alt="" />
            </div>
            <div class="tp-blog-author-info">
               <h5>{{ $post->author_name }} </h5>
               @if ($post->author_role)<span>{{ $post->author_role }} </span>@endif
            </div>
         </div>
      @endif
   </div>
</div>
