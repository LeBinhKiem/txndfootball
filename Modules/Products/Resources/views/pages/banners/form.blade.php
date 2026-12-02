@extends('base::layouts.master')

@section('content')
    <form class="admin-edit-form admin-banner-form" method="post" enctype="multipart/form-data"
          action="{{ $banner->exists ? route('put.banners.update', $banner) : route('post.banners.store') }}">
        @csrf
        @if($banner->exists)
            @method('PUT')
        @endif

        <div class="mb-4">
            <label for="banner-image" class="form-label fw-semibold">Ảnh banner</label>
            <input id="banner-image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('image') is-invalid @enderror" @unless($banner->exists) required @endunless
                   aria-describedby="banner-image-help">
            <div id="banner-image-help" class="form-text">
                JPG, PNG hoặc WebP, tối đa 5 MB. Nên dùng ảnh ngang khoảng 1920 × 800 px và để nội dung quan trọng gần giữa ảnh.
                @if($banner->exists) Chỉ chọn ảnh nếu muốn thay ảnh hiện tại. @endif
            </div>
            {!! get_error($errors, 'image') !!}
            @if($banner->exists)
                <img class="admin-banner-preview" src="{{ $banner->imageUrl() }}" alt="{{ $banner->alt_text }}" decoding="async">
            @endif
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="banner-alt" class="form-label fw-semibold">Mô tả ảnh tiếng Việt</label>
                <input id="banner-alt" name="alt_text" class="form-control @error('alt_text') is-invalid @enderror"
                       type="text" value="{{ old('alt_text', $banner->alt_text) }}" maxlength="200" required
                       aria-describedby="banner-alt-help">
                <div id="banner-alt-help" class="form-text">Mô tả ngắn nội dung ảnh cho trình đọc màn hình và công cụ tìm kiếm.</div>
                {!! get_error($errors, 'alt_text') !!}
            </div>
            <div class="col-md-6">
                <label for="banner-alt-en" class="form-label fw-semibold">Mô tả ảnh tiếng Anh</label>
                <input id="banner-alt-en" name="alt_text_en" class="form-control @error('alt_text_en') is-invalid @enderror"
                       type="text" value="{{ old('alt_text_en', $banner->alt_text_en) }}" maxlength="200"
                       aria-describedby="banner-alt-en-help">
                <div id="banner-alt-en-help" class="form-text">Nếu để trống, trang tiếng Anh sẽ dùng mô tả tiếng Việt.</div>
                {!! get_error($errors, 'alt_text_en') !!}
            </div>
            <div class="col-md-6">
                <label for="banner-order" class="form-label fw-semibold">Thứ tự hiển thị</label>
                <input id="banner-order" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                       type="number" min="0" max="9999" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                       required aria-describedby="banner-order-help">
                <div id="banner-order-help" class="form-text">Số nhỏ hơn xuất hiện trước.</div>
                {!! get_error($errors, 'sort_order') !!}
            </div>
            <div class="col-md-6">
                <label for="banner-visible" class="form-label fw-semibold">Trạng thái</label>
                @php($visibility = (string) old('is_visible', ($banner->is_visible ?? true) ? '1' : '0'))
                <select class="form-select @error('is_visible') is-invalid @enderror" id="banner-visible" name="is_visible">
                    <option value="1" {{ $visibility === '1' ? 'selected' : '' }}>Hiển thị trên trang chủ</option>
                    <option value="0" {{ $visibility === '0' ? 'selected' : '' }}>Ẩn trên trang chủ</option>
                </select>
                {!! get_error($errors, 'is_visible') !!}
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">{{ $banner->exists ? 'Lưu thay đổi' : 'Thêm banner' }}</button>
            <a href="{{ route('get.banners.index') }}" class="btn btn-light">Quay về danh sách</a>
        </div>
    </form>
@endsection
