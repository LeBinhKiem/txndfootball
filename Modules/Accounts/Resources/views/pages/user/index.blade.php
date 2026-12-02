@extends('base::layouts.master')
@section('content')
    <form method="get" class="admin-filter" aria-label="Lọc danh sách">
        <div class="admin-filter-field">
            <label for="filter-id">ID</label>
            <input type="text" class="form-control" id="filter-id" name="id" inputmode="numeric"
                   value="{{ form_query("id", $query) }}" placeholder="Nhập ID">
        </div>
        <div class="admin-filter-field">
            <label for="filter-email">Email</label>
            <input type="text" class="form-control" id="filter-email" name="email"
                   value="{{ form_query("email", $query) }}" placeholder="Nhập email">
        </div>
        <div class="admin-filter-field">
            <label for="filter-name">Tên</label>
            <input type="text" class="form-control" id="filter-name" name="name"
                   value="{{ form_query("name", $query) }}" placeholder="Nhập tên tài khoản">
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Accounts\Models\Enums\UserEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.user.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>
    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="30%">Thông tin cơ bản</th>
                <th scope="col" width="30%" class="text-center">Ảnh</th>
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
                                    @if($item->status == \Modules\Accounts\Models\Enums\UserEnum::STATUS_ACTIVE)
                                        <li>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#lock-{{ $item->id }}">
                                                <i class="fa-solid fa-user-gear"></i>
                                                <span>Khóa</span>
                                            </button>
                                        </li>
                                    @else
                                        <li>
                                            <form action="{{ route("post.user.unLock") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <button class="dropdown-item" type="submit">
                                                    <i class="fa-solid fa-user-gear"></i>
                                                    <span>Mở khóa</span>
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                        <td width="30%">
                            <div class="d-flex align-items-center">
                                <b>{{ $item->full_name }}</b>
                            </div>
                            <div class="mt-2">
                                <i class="fa-regular fa-envelope"></i> Email: {{ $item->email }}
                            </div>
                            <div class="mt-2">
                                <i class="fa-solid fa-user"></i> Tài khoản: {{ $item->name }}
                            </div>
                            @if($item->status == \Modules\Accounts\Models\Enums\UserEnum::STATUS_UN_ACTIVE)
                                <div class="mt-3">
                                    <span class="fw-bold text-danger">Lý do khóa:</span> {{ $item->reasonLock->reason ?? "Đang cập nhật" }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center">
                                        <span class="avatar avatar-lg rounded-circle me-2 border">
                                                <img alt="" loading="lazy" decoding="async"
                                                     onerror="this.onerror=null;this.src='{{ asset("images/avatar-default.png") }}';"
                                                     src="{{ \Dinhthang\FileUploader\Services\FileUploaderService::getInstance()->renderUrl($item->logo) }}">
                                             </span>
                        </td>
                        <td class="text-center">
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
                    <td colspan="8" class="admin-empty">Không tìm thấy dữ liệu.</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
    {!! \Modules\Base\Helpers\Classics\PaginateHelper::paginate($items, $query) !!}
    @foreach($items as $item)
        @if($item->status == \Modules\Accounts\Models\Enums\UserEnum::STATUS_ACTIVE)
            @include("accounts::pages.user.includes._inc_modal_lock", ["item" => $item])
        @endif
    @endforeach
@endsection
