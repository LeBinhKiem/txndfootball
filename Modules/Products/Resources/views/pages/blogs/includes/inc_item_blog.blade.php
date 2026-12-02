@php
    $categoryName = optional($item->blogCategory)->name ?: site_t('Tin tức');
    $authorName = optional($item->admin)->name ?: site_t('Ban biên tập');
    $summary = \Illuminate\Support\Str::limit(trim(strip_tags($item->short_description)), 130);
@endphp

<article class="news-card" itemscope itemtype="https://schema.org/NewsArticle">
    <a class="news-card__media" href="{{ route('get.blog.detail', $item->slug) }}"
       aria-label="Đọc bài: {{ $item->title }}">
        <img src="{{ render_url_upload($item->logo) }}"
             onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';"
             alt="{{ $item->title }}" loading="lazy" decoding="async" itemprop="image">
        <span>{{ $categoryName }}</span>
    </a>

    <div class="news-card__body">
        <div class="news-article-meta">
            <time datetime="{{ date('c', strtotime($item->created_at)) }}" itemprop="datePublished">
                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                {{ date('d/m/Y', strtotime($item->created_at)) }}
            </time>
            <span>
                <i class="fa-regular fa-clock" aria-hidden="true"></i>
                {{ calculate_time_for_read($item->content) }}
            </span>
        </div>

        <h2 itemprop="headline">
            <a href="{{ route('get.blog.detail', $item->slug) }}">{{ $item->title }}</a>
        </h2>
        <p itemprop="description">{{ $summary }}</p>

        <div class="news-card__footer">
            <div class="news-author news-author--compact" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ render_url_upload(optional($item->admin)->logo) }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/avatar-default.png') }}';"
                     alt="" loading="lazy" decoding="async">
                <strong itemprop="name">{{ $authorName }}</strong>
            </div>
            <a href="{{ route('get.blog.detail', $item->slug) }}" aria-label="Đọc tiếp: {{ $item->title }}">
                <span>{{ site_t('Đọc tiếp') }}</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
