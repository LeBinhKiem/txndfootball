@extends('base::layouts.master')
@section('page_actions')
    <a href="{{ route('get.products.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm sản phẩm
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
                   value="{{ form_query("name", $query) }}" placeholder="Nhập tên">
        </div>
        <div class="admin-filter-field">
            <label for="filter-category_id">Danh mục</label>
            <select class="form-select" id="filter-category_id" name="category_id">
                <option value="">Tất cả</option>
                @foreach($categories as $category)
                    <option {{ selectedCompareValue($query["category_id"] ?? [], $category->id) }}
                            value="{{ $category->id }}"> {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\ProductEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.products.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="25%">Sản phẩm</th>
                <th scope="col" width="15%">Giá</th>
                <th scope="col" width="25%">Mô tả</th>
                <th scope="col" class="text-center" width="10%">Trạng thái</th>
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
                                        <a class="dropdown-item" href="{{ route("get.products.edit", $item->id) }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            <span>Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form method="post" action="{{ route("post.products.delete") }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit"
                                                    data-confirm="Bạn có muốn xóa sản phẩm này?" data-confirm-action="Xóa sản phẩm"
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
                            <div class="admin-product-cell">
                                <img alt="" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/image-default.jpg') }}';"
                                     src="{{ render_url_upload($item->image) }}" width="52" height="52">
                                <div>
                                    <a class="fw-bold" href="{{ route('get.products.edit', $item->id) }}">{{ $item->name }}</a>
                                    <div><span class="badge bg-info">{{ $item->category->name ?? 'Chưa phân loại' }}</span></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong class="text-nowrap">{{ number_format($item->price, 0, ',', '.') }} ₫</strong>
                            <div class="text-muted">Giảm {{ $item->percent_sale }}%</div>
                        </td>
                        <td><span class="admin-cell-description">{{ limit_text($item->description, 200) }}</span></td>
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
