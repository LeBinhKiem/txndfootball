@extends('base::layouts.master')
@section('page_actions')
    <a href="{{ route('get.blog_categories.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm chuyên mục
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
            <label for="filter-name">Tên</label>
            <input type="text" class="form-control" id="filter-name" name="name"
                   value="{{ form_query("name", $query) }}" placeholder="Nhập tên danh mục">
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\BlogCategoriesEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.blog_categories.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="30%">Tên danh mục</th>
                <th scope="col" width="30%">Danh mục cha</th>
                <th scope="col" width="15%">Trạng thái</th>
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
                                        <a class="dropdown-item"
                                           href="{{ route("get.blog_categories.edit", $item->id) }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            <span>Sửa</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                        <td>
                            {{ $item->name  }}
                        </td>
                        <td>
                            @if(!empty($item->parent))
                                <div>
                                    #ID: {{ $item->parent->id }}
                                </div>

                                <div>
                                    {{ $item->parent->name  }}
                                </div>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            @if($item->status)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-danger">Dừng hoạt động</span>
                            @endif
                        </td>
                        <td>{{ date('d-m-Y H:i:s', strtotime($item->updated_at)) }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="admin-empty">Không tìm thấy dữ liệu.</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
        {!! \Modules\Base\Helpers\Classics\PaginateHelper::paginate($items, $query) !!}
@endsection
