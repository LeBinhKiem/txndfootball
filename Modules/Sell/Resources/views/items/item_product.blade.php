<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-xs-12 mb-5">
    <div class="bg-white p-3 shadow product-card">
        <a href="{{ route("get.sell.detail", $item->id) }}">
            <img src="{{ render_url_upload($item->image) }}" class="product-card__image" alt="{{ $item->name }}" loading="lazy" decoding="async"
                 onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';">
            <div class="mt-3">
                <div class="fw-light text-center fs-14px mb-2 text-primary-web fw-bold">{{ site_t($item->category->name ?? 'Sản phẩm') }}</div>
                <div class="fw-bold second-row-dot text-center mb-2 text-dark">{{ $item->name }}</div>
                <div class="d-flex justify-content-center align-items-center text-light mb-3">
                    @for($star = 1; $star <=5 ; $star++)
                        <i class="fa-solid fa-star {{ $star <= $item->vote ? "text-warning"  : "text-gray"}}"></i>
                    @endfor
                </div>
                <div class="fw-bold text-body text-center">
                    @if($item->percent_sale > 0)
                        <span class="strikethrough text-gray me-1">
                        {{ number_format($item->price) }} {{ site_t('VNĐ') }}
                </span>
                    @endif
                    {{ number_format($item->price * (100 - $item->percent_sale) / 100) }} {{ site_t('VNĐ') }}
                </div>
            </div>
        </a>
    </div>
</div>
