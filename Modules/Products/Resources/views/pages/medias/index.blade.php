@extends('base::layouts.master')
@section('page_actions')
    <a href="{{ route('get.medias.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm video
    </a>
@endsection

@section('content')
    <form method="get" class="admin-filter" aria-label="Lọc danh sách">
        <div class="admin-filter-field">
            <label for="filter-id">ID</label>
            <input type="text" class="form-control" id="filter-id" name="id" inputmode="numeric"
                   value="{{ form_query("id", $query) }}" placeholder="Nhập ID">
        </div>
        <div class="admin-filter-field">
            <label for="filter-title">Tiêu đề</label>
            <input type="text" class="form-control" id="filter-title" name="title"
                   value="{{ form_query("title", $query) }}" placeholder="Nhập tiêu đề">
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.medias.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="30%">Tiêu đề</th>
                <th scope="col" width="20%">Hình ảnh</th>
                <th scope="col" width="25%">Youtube</th>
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
                                    <li>
                                        <a class="dropdown-item" href="{{ route("get.medias.edit", $item->id) }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            <span>Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form method="post" action="{{ route("post.medias.delete") }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit"
                                                    data-confirm="Bạn có muốn xóa nội dung media này?" data-confirm-action="Xóa nội dung media"
                                                    class="dropdown-item">
                                                <i class="fa-solid fa-trash-can"></i>
                                                <span>Xóa</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td style="text-wrap: wrap">
                            {{ $item->title }}
                        </td>

                        <td>
                            <div class="image image-lg rounded-circle mt-2 me-2">
                                <img alt="" loading="lazy" decoding="async" style="width: 150px; height: 100px"
                                     onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                                     src="{{ render_url_upload($item->image) }}">
                            </div>
                        </td>
                        <td>
                            @if(!empty($item->youtube))
                                <iframe width="250" height="150"
                                        src="{{ $item->youtube }}"
                                        title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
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
