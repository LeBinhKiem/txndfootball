@extends('base::layouts.master')

@section('page_title', $item->title)

@section('css')
    <link rel="stylesheet" href="{{ asset('css/article-detail.css') }}?v={{ filemtime(public_path('css/article-detail.css')) }}">
@endsection

@section('script')
    <script src="{{ asset('js/article-comments.js') }}?v={{ filemtime(public_path('js/article-comments.js')) }}" defer></script>
@endsection

@section('content')
    @php
        $canEdit = get_admin_id() == $item->admin_id || get_admin()->permission == \Modules\Accounts\Models\Enums\AdminEnum::SUPER_ADMIN;
        $siteName = \Modules\Products\Services\BlogArticlePresentation::SITE_NAME;
    @endphp
    <div class="article-page admin-article-view">
        <div class="admin-article-view__toolbar">
            <a class="admin-article-view__back" href="{{ route('get.blog.index') }}">Danh sách bài viết</a>
            <div class="admin-page-actions">
                @if($canEdit)
                    <a href="{{ route('get.blog.edit', $item->id) }}" class="btn btn-light">
                        <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Chỉnh sửa
                    </a>
                @endif
                <a href="{{ $canonicalUrl }}" class="btn btn-primary" target="_blank" rel="noopener">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Trang công khai
                </a>
            </div>
        </div>

        <div class="admin-article-view__layout">
            <article class="news-article admin-article-view__story" aria-labelledby="admin-article-title">
                <header class="news-article__header">
                    <div class="admin-article-view__context">
                        @if($item->blogCategory)
                            <span class="news-article__category">{{ $item->blogCategory->name }}</span>
                        @endif
                        <span class="admin-article-view__status">Đã xuất bản</span>
                    </div>
                    <h1 id="admin-article-title">{{ $item->title }}</h1>
                    @if($lead !== '')
                        <p class="news-article__lead">{{ $lead }}</p>
                    @endif
                    <div class="news-article__byline">
                        <div class="news-article__author">
                            <img src="{{ $authorAvatar }}" alt="" width="40" height="40" decoding="async"
                                 onerror="this.onerror=null;this.src='{{ asset('images/avatar-default-small.webp') }}';">
                            <div>
                                <strong>{{ $authorName ?: $siteName }}</strong>
                                <div class="news-article__meta">
                                    @if($published)
                                        <span>Đăng ngày <time datetime="{{ $published->toIso8601String() }}">{{ $published->format('d/m/Y, H:i') }}</time></span>
                                    @endif
                                    @if($updated)
                                        <span>Cập nhật <time datetime="{{ $updated->toIso8601String() }}">{{ $updated->format('d/m/Y, H:i') }}</time></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a class="news-article__comment-link" href="#comments">
                            <i class="fa-regular fa-comment" aria-hidden="true"></i> Bình luận <span data-article-comment-count>{{ $commentCount }}</span>
                        </a>
                    </div>
                </header>

                @if($coverUrl)
                    <div class="news-article__cover">
                        <img src="{{ $coverUrl }}" alt="{{ $item->title }}" width="960" height="540" decoding="async">
                    </div>
                @endif
                @if($previewBody !== '' || $tags->isNotEmpty())
                    <div class="news-article__body">
                        @if($previewBody !== '')
                            <div class="article-prose">{!! $previewBody !!}</div>
                        @endif
                        @if($tags->isNotEmpty())
                            <ul class="news-article__tags" aria-label="Chủ đề bài viết">
                                @foreach($tags as $tag)
                                    <li><a href="{{ route('get.blog.search', ['tag' => mb_strtolower($tag)]) }}">{{ $tag }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </article>

            <aside class="article-related admin-article-view__seo" aria-labelledby="admin-article-seo-title">
                <h2 id="admin-article-seo-title">Thông tin SEO</h2>
                <dl class="admin-article-view__metadata">
                    <div>
                        <dt>Tiêu đề SEO</dt>
                        <dd>{{ $item->title }} | {{ $siteName }}</dd>
                    </div>
                    <div>
                        <dt>Mô tả</dt>
                        <dd>{{ $metaDescription }}</dd>
                    </div>
                    <div>
                        <dt>URL chính tắc</dt>
                        <dd><a href="{{ $canonicalUrl }}" target="_blank" rel="noopener">{{ $canonicalUrl }}</a></dd>
                    </div>
                    @if($shareImage)
                        <div>
                            <dt>Ảnh khi chia sẻ</dt>
                            <dd><img src="{{ $shareImage }}" alt="" width="320" height="180" loading="lazy" decoding="async"></dd>
                        </div>
                    @endif
                </dl>
            </aside>

            @include('base::layouts.includes.inc_comment')
        </div>
    </div>
@endsection
