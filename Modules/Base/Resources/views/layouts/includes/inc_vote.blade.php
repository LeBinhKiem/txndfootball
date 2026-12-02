@php
    $currentReview = $vote['current'];
    $reviews = $vote['list']->getCollection();
    if ($currentReview) {
        $reviews = $reviews->reject(fn ($review) => $review->id === $currentReview->id)->prepend($currentReview);
    }
@endphp

<div class="product-reviews {{ $vote['total'] ? 'product-reviews--rated' : '' }}">
    @if($vote['total'])
        <div class="product-score">
            <p class="product-score__headline">
                <i class="fa-solid fa-star" aria-hidden="true"></i>
                <strong>{{ $formattedRating }}<span>/5</span></strong>
            </p>
            <p class="product-score__count">{{ $ratingLabel }}</p>
            <ul class="product-score__distribution">
                @foreach(range(5, 1) as $star)
                    @php($count = $vote['counts']->get($star, 0))
                    <li>
                        <span aria-label="{{ site_t(':number sao', ['number' => $star]) }}">
                            {{ $star }} <i class="fa-solid fa-star" aria-hidden="true"></i>
                        </span>
                        <progress value="{{ $count }}" max="{{ $vote['total'] }}" aria-hidden="true"></progress>
                        <span>{{ $count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="product-review-content">
        @if(!$currentReview)
            @if($canReview)
                <form class="product-review-form" method="post" action="{{ route('post.vote.vote') }}">
                    @csrf
                    <input type="hidden" name="model_id" value="{{ $vote['model_id'] }}">
                    <input type="hidden" name="model" value="{{ $vote['model'] }}">
                    <fieldset>
                        <legend>{{ site_t('Chọn số sao') }}</legend>
                        <div class="product-review-options">
                            @foreach(range(1, 5) as $star)
                                <label>
                                    <input class="visually-hidden" type="radio" name="star" value="{{ $star }}"
                                           aria-label="{{ site_t(':number sao', ['number' => $star]) }}"
                                           @if((string) old('star') === (string) $star) checked @endif required>
                                    <span aria-hidden="true">{{ $star }} <i class="fa-solid fa-star"></i></span>
                                </label>
                            @endforeach
                        </div>
                        {!! get_error($errors, 'star') !!}
                    </fieldset>
                    <div>
                        <label for="product-review-text">{{ site_t('Nhập đánh giá (Không bắt buộc)') }}</label>
                        <textarea id="product-review-text" name="description" rows="3" maxlength="2000">{{ old('description') }}</textarea>
                        {!! get_error($errors, 'description') !!}
                    </div>
                    <button class="product-action" type="submit">{{ site_t('Gửi đánh giá') }}</button>
                </form>
            @else
                <div class="product-review-notice site-inline-notice" data-notice-type="info" data-nosnippet>
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <div>
                        <p>{{ site_t('Bạn chỉ có thể đánh giá sản phẩm đã mua trong đơn hàng có trạng thái Thành công.') }}</p>
                        @if(get_user_id())
                            <a href="{{ route('get.sell.order') }}">{{ site_t('Đơn hàng của tôi') }}</a>
                        @else
                            <a href="{{ route('get.auth_user.login') }}">{{ site_t('Đăng nhập để có thể đánh giá') }}</a>
                        @endif
                    </div>
                </div>
            @endif
        @endif

        @forelse($reviews as $review)
            @php($isOwn = $currentReview && $review->id === $currentReview->id)
            <article class="product-review">
                <header>
                    <div>
                        <h3>{{ $isOwn ? site_t('Đánh giá của bạn') : (($review->user->full_name ?? '') ?: ($review->user->name ?? site_t('Khách hàng'))) }}</h3>
                        <div class="product-review__meta">
                            <span class="product-review__stars" aria-label="{{ site_t(':number sao', ['number' => $review->star]) }}">
                                @foreach(range(1, 5) as $star)
                                    <i class="fa-{{ $star <= $review->star ? 'solid' : 'regular' }} fa-star" aria-hidden="true"></i>
                                @endforeach
                            </span>
                            @if($review->created_at)
                                <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format(app()->getLocale() === 'en' ? 'j M Y' : 'd/m/Y') }}</time>
                            @endif
                        </div>
                    </div>
                    @if($isOwn)
                        <form action="{{ route('post.vote.delete') }}" method="post"
                              data-confirm="{{ site_t('Bạn có muốn xóa đánh giá này?') }}" data-confirm-action="{{ site_t('Xóa đánh giá') }}">
                            @csrf
                            <input type="hidden" name="model_id" value="{{ $vote['model_id'] }}">
                            <input type="hidden" name="model" value="{{ $vote['model'] }}">
                            <button type="submit" class="product-review__delete" aria-label="{{ site_t('Xóa đánh giá') }}">
                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i> {{ site_t('Xóa') }}
                            </button>
                        </form>
                    @endif
                </header>
                @if(filled($review->description))
                    <p>{{ $review->description }}</p>
                @endif
            </article>
        @empty
            @if(!$vote['total'])
                <p class="product-review-empty">{{ site_t('Chưa có đánh giá cho sản phẩm này.') }}</p>
            @endif
        @endforelse
        @if($vote['list']->hasPages())
            {{ $vote['list']->links() }}
        @endif
    </div>
</div>
