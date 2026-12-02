<a class="article-related__link" href="{{ route('get.blog.detail', $relatedArticle->slug) }}">
    <img src="{{ render_url_upload((string) $relatedArticle->logo) ?: asset('images/image-default.jpg') }}"
         alt="" width="96" height="66" loading="lazy" decoding="async"
         onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
    <div>
        <h3>{{ $relatedArticle->title }}</h3>
        @if($relatedArticle->created_at)
            <time datetime="{{ $relatedArticle->created_at->toIso8601String() }}">{{ $relatedArticle->created_at->translatedFormat($dateFormat) }}</time>
        @endif
    </div>
</a>
