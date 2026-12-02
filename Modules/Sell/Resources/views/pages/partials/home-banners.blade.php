@if($banners->isEmpty())
    <img class="home-hero__image" src="{{ asset('images/background_home.webp') }}"
         alt="{{ site_t('Sân vận động Nam Định') }}" width="1920" height="1205"
         loading="eager" fetchpriority="high" decoding="async">
@else
    <div class="home-banner" role="group" aria-label="{{ site_t('Banner trang chủ') }}"
         @if($banners->count() > 1) data-home-banner @endif>
        @foreach($banners as $banner)
            <div class="home-banner__slide" @unless($loop->first) hidden @endunless>
                <img class="home-hero__image" src="{{ $banner->imageUrl() }}" alt="{{ $banner->altTextFor(app()->getLocale()) }}"
                     loading="{{ $loop->first ? 'eager' : 'lazy' }}" fetchpriority="{{ $loop->first ? 'high' : 'low' }}" decoding="async">
            </div>
        @endforeach

        @if($banners->count() > 1)
            <div data-banner-controls hidden>
                <button class="home-banner__control home-banner__previous" type="button" data-banner-step="-1"
                        aria-label="{{ site_t('Ảnh trước') }}">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button class="home-banner__control home-banner__next" type="button" data-banner-step="1"
                        aria-label="{{ site_t('Ảnh tiếp theo') }}">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <span class="visually-hidden" role="status" data-banner-status
                  data-label="{{ site_t('Ảnh :current trên :total', ['current' => '{current}', 'total' => $banners->count()]) }}"></span>
        @endif
    </div>
@endif
