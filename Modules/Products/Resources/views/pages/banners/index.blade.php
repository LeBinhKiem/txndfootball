@extends('base::layouts.master')

@section('page_actions')
    <a href="{{ route('get.banners.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm banner
    </a>
@endsection

@section('content')

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table admin-banners-table">
            <thead>
            <tr>
                <th scope="col">Ảnh</th>
                <th scope="col">Mô tả ảnh</th>
                <th scope="col">Thứ tự</th>
                <th scope="col">Trạng thái</th>
                <th scope="col">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            @forelse($banners as $banner)
                <tr>
                    <td><img class="admin-banner-thumb" src="{{ $banner->imageUrl() }}" alt="" width="144" height="72" loading="lazy" decoding="async"></td>
                    <th scope="row">{{ $banner->alt_text }}</th>
                    <td>{{ $banner->sort_order }}</td>
                    <td>
                        <span class="badge {{ $banner->is_visible ? 'bg-success' : 'bg-warning' }}">
                            {{ $banner->is_visible ? 'Đang hiển thị' : 'Đang ẩn' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-light btn-sm" href="{{ route('get.banners.edit', $banner) }}"
                               aria-label="Sửa banner {{ $banner->alt_text }}">Sửa</a>
                            <form method="post" action="{{ route('delete.banners.destroy', $banner) }}"
                                  data-confirm="Bạn có muốn xóa banner này?" data-confirm-action="Xóa banner">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                        aria-label="Xóa banner {{ $banner->alt_text }}">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="admin-empty">Chưa có banner. Trang chủ đang dùng ảnh mặc định của câu lạc bộ.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($banners->hasPages())
        <div class="mt-3">{{ $banners->links() }}</div>
    @endif
@endsection
