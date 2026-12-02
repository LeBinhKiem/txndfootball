@extends('base::layouts.master')
@section('page_actions')
    <a href="{{ route('get.blog.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm bài viết
    </a>
@endsection

@section('content')
    <form method="get" class="admin-filter" aria-label="Lọc danh sách">
        <div class="admin-filter-field">
            <label for="filter-id">ID</label>
            <input type="text" class="form-control" id="filter-id" name="id" inputmode="numeric"
                   value="{{ form_query("id", $query) }}" placeholder="Nhập ID blog">
        </div>
        <div class="admin-filter-field">
            <label for="filter-title">Tiêu đề</label>
            <input type="text" class="form-control" id="filter-title" name="title"
                   value="{{ form_query("title", $query) }}" placeholder="Nhập tên blog">
        </div>
        <div class="admin-filter-field">
            <label for="filter-blog_category_id">Chuyên mục</label>
            <select class="form-select" id="filter-blog_category_id" name="blog_category_id">
                <option value="">Tất cả</option>
                @foreach($blogCategories as $blogCategory)
                    <option {{ selectedCompareValue($query["blog_category_id"] ?? [], $blogCategory->id) }}
                            value="{{ $blogCategory->id }}"> {{ $blogCategory->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-field">
            <label for="filter-admin_id">Người đăng</label>
            <select class="form-select" id="filter-admin_id" name="admin_id">
                <option value="">Tất cả</option>
                @foreach($admins as $admin)
                    <option {{ selectedCompareValue($query["admin_id"] ?? [], $admin->id) }}
                            value="{{ $admin->id }}"> {{ $admin->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\BLogEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.blog.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>
    <br>
    <img src="https://i.imgur.com/omJcZka.png" alt="">

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="30%">Bài viết</th>
                <th scope="col" width="15%" class="text-center">Ảnh</th>
                <th scope="col" width="15%">Danh mục</th>
                <th scope="col" class="text-center" width="15%">Trạng thái</th>
                <th scope="col" width="15%">Ngày cập nhật</th>
            </tr>
            </thead>
            <tbody>
            @if(count($items) > 0)
                @foreach($items as $item)
                    <tr>
                        <th scope="row">{{ $item->id }}</th>
                        <td class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-secondary dropdown-toggle admin-row-action" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Thao tác cho mục số {{ $item->id }}">
                                    <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    @if($item->status)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('get.blog.preview', $item->id) }}">
                                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                                <span>Xem bài viết</span>
                                            </a>
                                        </li>
                                    @endif
                                    <li>
                                        <a class="dropdown-item" href="{{ route("get.blog.edit", $item->id) }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            <span>Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form method="post" action="{{ route("post.blog.delete") }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit"
                                                    data-confirm="Bạn có muốn xóa bài viết này?" data-confirm-action="Xóa bài viết"
                                                    class="dropdown-item">
                                                <i class="fa-solid fa-trash-can"></i>
                                                <span>Xóa</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td>
                            <b class="d-block">
                                <a href="{{ route($item->status ? 'get.blog.preview' : 'get.blog.edit', $item->id) }}">{{ limit_text($item->title, 48) }}</a>
                            </b>
                            <small class="d-block mt-1">#Admin: {{ $item->admin->name  }}</small>
                        </td>
                        <td class="text-center">
                            <div class="avatar avatar-lg rounded-circle ">
                                <img alt="" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                                     src="{{ render_url_upload($item->logo) }}">
                            </div>
                        </td>
                        <td>
                            {{ $item->blogCategory->name }}
                        </td>
                        <td class="text-center">
                            @if($item->status)
                                <span class="badge bg-success">Hiển thị</span>
                            @else
                                <span class="badge bg-danger">Không hiển thị</span>
                            @endif
                        </td>
                        <td>{{ date('d-m-Y H:i:s', strtotime($item->updated_at)) }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" class="admin-empty">Không tìm thấy dữ liệu.</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
    {!! \Modules\Base\Helpers\Classics\PaginateHelper::paginate($items, $query) !!}
@endsection
