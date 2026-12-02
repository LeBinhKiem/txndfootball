@extends("sell::layouts.master")
@section("content")
    <h1 class="visually-hidden">{{ site_t('Câu lạc bộ bóng đá Thép Xanh Nam Định') }}</h1>

    <section class="container home-hero" aria-label="{{ site_t('Thông tin trận đấu và bảng xếp hạng') }}">
        @include('sell::pages.partials.home-banners')
        <div class="home-hero__panel">
            <div class="row">
                <div class="col-lg-6 col-12 text-white">
                    <div class="p-3">
                        <h2 class="home-hero__heading">{{ site_t('Trận đấu tiếp theo') }}</h2>
                        @if($nextMatch)
                            <div class="text-center mb-5" style="font-size: 24px;">
                                <p class="mb-0" style="font-weight: bold;">{{ $nextMatch['league'] }}</p>
                                <p class="mb-1">{{ \Carbon\Carbon::parse($nextMatch["date"])->format('d/m/Y') }}</p>
                            </div>
                            <div class="home-hero__teams">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $nextMatch['home_team']['image'] }}" alt="{{ $nextMatch['home_team']['name'] }}">
                                </div>
                                <span class="home-hero__time">{{ \Carbon\Carbon::parse($nextMatch["date"])->format('H:i') }}</span>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $nextMatch['away_team']['image'] }}" alt="{{ $nextMatch['away_team']['name'] }}">
                                </div>
                            </div>
                            <div class="mt-5 text-center">
                                <a class="btn border text-white" href="https://datve.clbnamdinh.vn/" target="_blank" rel="noopener noreferrer">{{ site_t('Mua Vé') }}</a>
                            </div>
                        @else
                            <div class="text-white text-center"> 
                                <div class="text-center">{{ site_t('Đang cập nhật') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6 col-12 text-white">
                    <div class="p-3">
                        <h2 class="home-hero__heading">{{ site_t('Bảng xếp hạng') }}</h2>
                        <div class="text-white">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th scope="col">{{ site_t('Thứ hạng') }}</th>
                                    <th scope="col">{{ site_t('Câu lạc bộ') }}</th>
                                    <th scope="col" class="text-center">{{ site_t('Trận') }}</th>
                                    <th scope="col" class="text-center">{{ site_t('Điểm') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse(array_slice($ranks, 0, 6) as $index => $rank)
                                    <tr>
                                        <th scope="row" class="text-center">{{ $rank['rank'] ?? $index + 1 }}</th>
                                        <td>
                                            @if(!empty($rank['team']['logo']))
                                                <img src="{{ $rank['team']['logo'] }}"
                                                     alt="{{ $rank['team']['name'] }}"
                                                     width="30" height="30" loading="lazy">
                                            @endif
                                            {{ $rank['team']['name'] }}
                                        </td>
                                        <td class="text-center">{{ $rank['played'] }}</td>
                                        <td class="text-center">{{ $rank['points'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ site_t('Đang cập nhật') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                            <div class="text-center">
                                <a href="{{ route('get.match.rank') }}" class="text-white"
                                   aria-label="{{ site_t('Bảng xếp hạng') }}">
                                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="site-section bg-primary-web" aria-labelledby="home-introduce-title">
        <div class="container">
            <header class="site-section__header site-section__header--light">
                <div>
                    <span class="site-section__eyebrow">{{ site_t('Về câu lạc bộ') }}</span>
                    <h2 class="site-section__title" id="home-introduce-title">Thép Xanh Nam Định</h2>
                </div>
                <a href="{{ route('get.introduce.index') }}" class="site-section__more"
                   aria-label="{{ site_t('Xem chi tiết giới thiệu Câu lạc bộ Thép Xanh Nam Định') }}">
                    {{ site_t('Xem chi tiết') }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </header>
            @php
                $introParagraphs = preg_split('/\R\s*\R/u', trim((string) ($info->introduce ?? '')), 3, PREG_SPLIT_NO_EMPTY);
            @endphp
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-12 col-lg-6 home-intro__copy">
                    @forelse(array_slice($introParagraphs ?: [], 0, 2) as $paragraph)
                        @php($copy = site_t($paragraph))
                        <p lang="{{ $copy === $paragraph ? 'vi' : app()->getLocale() }}">{{ $copy }}</p>
                    @empty
                        <p>{{ site_t('Thép Xanh Nam Định là câu lạc bộ bóng đá chuyên nghiệp của Nam Định, thi đấu trên sân nhà Thiên Trường.') }}</p>
                    @endforelse
                </div>
                <div class="col-12 col-lg-6">
                    <img src="{{ asset("images/image2.jpg") }}" class="home-intro__image"
                         alt="{{ site_t('Câu lạc bộ bóng đá Thép Xanh Nam Định') }}" width="960" height="540"
                         loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </section>
    <section class="site-section bg-white" aria-labelledby="home-video-title">
        <div class="container">
            <header class="site-section__header">
                <div>
                    <span class="site-section__eyebrow">{{ site_t('Khoảnh khắc trên sân cỏ') }}</span>
                    <h2 class="site-section__title" id="home-video-title">{{ site_t('Video nổi bật') }}</h2>
                </div>
                <a href="{{ route('get.media.index') }}" class="site-section__more"
                   aria-label="{{ site_t('Xem tất cả video của câu lạc bộ') }}">
                    {{ site_t('Xem tất cả') }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </header>
            <div class="row">
                @foreach($medias as $media)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-4">
                        <div data-bs-toggle="modal" data-bs-target="#youtubeModal" data-ytb="{{ $media->youtube }}"
                             class="bg-white d-flex flex-column justify-content-center align-items-center h-100 shadow pe-auto">
                            <img src="{{ render_url_upload($media->image) }}" class="media-cover"
                                 alt="Video {{ $media->title }}" loading="lazy" decoding="async"
                                 onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                            >
                            <div class="p-4 w-100">
                                <h3 class="fs-18px three-dot w-100 fw-bold text-brown mb-0">
                                    {{ limit_text($media->title, 50) }}
                                </h3>
                                @if($media->created_at)
                                    <div class="mt-2 fs-13px text-end">
                                        <time datetime="{{ \Carbon\Carbon::parse($media->created_at)->toIso8601String() }}">
                                            {{ calculate_time($media->created_at) }}
                                        </time>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="site-section bg-primary-web" aria-labelledby="home-products-title">
        <div class="container">
            <header class="site-section__header site-section__header--light">
                <div>
                    <span class="site-section__eyebrow">{{ site_t('Cửa hàng chính thức') }}</span>
                    <h2 class="site-section__title" id="home-products-title">{{ site_t('Sản phẩm nổi bật') }}</h2>
                </div>
                <a href="{{ route('get.sell.search') }}" class="site-section__more"
                   aria-label="{{ site_t('Xem tất cả sản phẩm của câu lạc bộ') }}">
                    {{ site_t('Xem tất cả') }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </header>
            <div class="row">
                @foreach($items as $item)
                    @include("sell::items.item_product", ["item" => $item])
                @endforeach
            </div>
        </div>
    </section>

    <section class="site-section bg-white" aria-labelledby="home-news-title">
        <div class="container">
            <header class="site-section__header">
                <div>
                    <span class="site-section__eyebrow">{{ site_t('Cập nhật từ câu lạc bộ') }}</span>
                    <h2 class="site-section__title" id="home-news-title">{{ site_t('Tin tức mới nhất') }}</h2>
                </div>
                <a href="{{ route('get.blog.search') }}" class="site-section__more"
                   aria-label="{{ site_t('Xem tất cả tin tức của câu lạc bộ') }}">
                    {{ site_t('Xem tất cả') }}
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </header>
            <div class="row">
                @foreach($blogs as $blog)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-4">
                        <div
                                class="bg-white d-flex flex-column justify-content-center align-items-center h-100 shadow">
                            <img src="{{ render_url_upload($blog->logo) }}" class="news-cover"
                                 alt="{{ site_t('Ảnh bài viết :title', ['title' => $blog->title]) }}" loading="lazy" decoding="async"
                                 onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                            >
                            <div class="p-4 w-100">
                                <h3 class="fs-18px three-dot w-100 fw-bold mb-0">
                                    <a href="{{ route("get.blog.detail", $blog->slug) }}" class="text-brown">
                                        {{ limit_text($blog->title, 100) }}
                                    </a>
                                </h3>
                                <div class="mt-2 three-dot w-100">
                                    {{ limit_text($blog->short_description, 100) }} 
                                </div>
                                <div class=" mt-2 fs-13px text-end">
                                    {{ calculate_time($blog->created_at) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="modal fade" id="youtubeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="" id="youtubeVideo" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('script')
    @if($banners->count() > 1)
        <script src="{{ asset('js/home-banners.js') }}?v={{ filemtime(public_path('js/home-banners.js')) }}" defer></script>
    @endif
    <script>
        // Khi modal được mở, gán URL video YouTube vào iframe
        $('#youtubeModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Nút đã kích hoạt modal
            let youtube = button.attr("data-ytb");
            var modal = $(this);
            modal.find('#youtubeVideo').attr('src', youtube);
        });

        // Khi modal được đóng, xóa URL video YouTube khỏi iframe
        $('#youtubeModal').on('hide.bs.modal', function (event) {
            var modal = $(this);
            modal.find('#youtubeVideo').attr('src', '');
        });
    </script>
@stop
