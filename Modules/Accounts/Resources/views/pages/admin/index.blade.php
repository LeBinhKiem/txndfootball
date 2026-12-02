@extends('base::layouts.master')
@section('page_actions')
    @if($isSuperAdmin)
        <a href="{{ route('get.admin.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm quản trị viên
        </a>
    @endif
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
                   value="{{ form_query("name", $query) }}" placeholder="Nhập họ tên">
        </div>
        <div class="admin-filter-field">
            <label for="filter-email">Email</label>
            <input type="text" class="form-control" id="filter-email" name="email"
                   value="{{ form_query("email", $query) }}" placeholder="Nhập email">
        </div>
        <div class="admin-filter-field">
            <label for="filter-phone_number">Số điện thoại</label>
            <input type="text" class="form-control" id="filter-phone_number" name="phone_number" inputmode="tel"
                   value="{{ form_query("phone_number", $query) }}" placeholder="Nhập số điện thoại">
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Accounts\Models\Enums\AdminEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.admin.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table admin-accounts-table">
            <colgroup>
                <col class="admin-accounts-id">
                @if($isSuperAdmin)
                    <col class="admin-accounts-actions">
                @endif
                <col>
                <col class="admin-accounts-avatar">
                <col class="admin-accounts-contact">
                <col class="admin-accounts-status">
                <col class="admin-accounts-updated">
            </colgroup>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    @if($isSuperAdmin)
                        <th scope="col"><span class="visually-hidden">Thao tác</span></th>
                    @endif
                    <th scope="col">Thông tin</th>
                    <th scope="col" class="text-center">Ảnh</th>
                    <th scope="col">Thông tin liên hệ</th>
                    <th scope="col" class="text-center">Trạng thái</th>
                    <th scope="col" class="admin-account-updated">Ngày cập nhật</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    @php
                        $updatedAt = $item->updated_at ? \Illuminate\Support\Carbon::parse($item->updated_at) : null;
                    @endphp
                    <tr @class(['highlight-admin' => $item->id == get_admin()->id])>
                        <th scope="row">{{ $item->id }}</th>
                        @if($isSuperAdmin)
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle admin-row-action" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Thao tác cho mục số {{ $item->id }}">
                                        <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        @if($item->permission == \Modules\Accounts\Models\Enums\AdminEnum::NORMAL_ADMIN)
                                            <li>
                                                <a class="dropdown-item" href="{{ route('get.admin.edit', $item->id) }}">
                                                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Sửa
                                                </a>
                                            </li>
                                        @endif
                                        <li>
                                            <a class="dropdown-item" href="{{ route('get.admin.updatePassword', $item->id) }}">
                                                <i class="fa-solid fa-user-gear" aria-hidden="true"></i> Thay đổi mật khẩu
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        @endif
                        <td>
                            <div class="admin-account-name">
                                <strong>{{ $item->name }}</strong>
                                @if($item->permission == \Modules\Accounts\Models\Enums\AdminEnum::SUPER_ADMIN)
                                    <span class="badge bg-info">Super Admin</span>
                                @endif
                            </div>
                            <div class="mt-2">
                                <i class="fa-regular fa-envelope" aria-hidden="true"></i> Email: {{ $item->email }}
                            </div>
                            <div>
                                <i class="fa-solid fa-mars-and-venus" aria-hidden="true"></i>
                                Giới tính: {{ \Modules\Accounts\Models\Enums\AdminEnum::ARR_SEX[$item->sex] ?? 'Chưa cập nhật' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="avatar avatar-lg rounded-circle border">
                                <img alt="" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/avatar-default.png') }}';"
                                     src="{{ render_url_upload($item->logo) }}">
                            </span>
                        </td>
                        <td>
                            <div>SĐT: {{ $item->phone_number ?? 'Đang cập nhật' }}</div>
                            <div>Skype: {{ $item->skype ?? 'Đang cập nhật' }}</div>
                        </td>
                        <td class="text-center">
                            @if($item->status)
                                <span class="badge bg-success">Hoạt động</span>
                            @else
                                <span class="badge bg-danger">Dừng hoạt động</span>
                            @endif
                        </td>
                        <td class="admin-account-updated">
                            @if($updatedAt)
                                <time datetime="{{ $updatedAt->toIso8601String() }}">
                                    <span>{{ $updatedAt->format('d/m/Y') }}</span>
                                    <span>{{ $updatedAt->format('H:i:s') }}</span>
                                </time>
                            @else
                                <span class="text-muted">Chưa cập nhật</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isSuperAdmin ? 7 : 6 }}" class="admin-empty">Không tìm thấy dữ liệu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {!! \Modules\Base\Helpers\Classics\PaginateHelper::paginate($items, $query) !!}
@endsection
