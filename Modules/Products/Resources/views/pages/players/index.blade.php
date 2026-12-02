@extends('base::layouts.master')
@section('page_actions')
    <a href="{{ route('get.players.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Thêm cầu thủ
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
                   value="{{ form_query("name", $query) }}" placeholder="Nhập tên cầu thủ">
        </div>
        <div class="admin-filter-field">
            <label for="filter-team">Đội</label>
            <select class="form-select" id="filter-team" name="team">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\PlayerEnum::TEAM as $team => $value)
                    <option {{ selectedCompareValue($query["team"] ?? [], $team) }}  value="{{ $team }}">{{ $value }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-field">
            <label for="filter-position">Vị trí</label>
            <select class="form-select" id="filter-position" name="position">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\PlayerEnum::POSITION as $position => $value)
                    <option {{ selectedCompareValue($query["position"] ?? [], $position) }} value="{{ $position }}">{{ $value }}</option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.players.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="20%">Cầu thủ</th>
                <th scope="col" width="20%">Thông số</th>
                <th scope="col" class="text-center" width="10%">Số áo</th>
                <th scope="col" width="10%">Vị trí</th>
                <th scope="col" width="15%">Team</th>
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
                                        <a class="dropdown-item" href="{{ route("get.players.edit", $item->id) }}">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            <span>Sửa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form method="post" action="{{ route("post.players.delete") }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit"
                                                    data-confirm="Bạn có muốn xóa cầu thủ này?" data-confirm-action="Xóa cầu thủ"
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
                                <a href="{{ route('get.players.edit', $item->id) }}">{{ $item->name }}</a>
                            </b>
                            <div class="avatar avatar-lg rounded-circle mt-2  me-2">
                                <img alt="" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                                     src="{{ render_url_upload($item->avatar) }}">
                            </div>
                        </td>
                        <td>
                            <div class="">
                                #Ngày sinh: {{ date('d-m-Y', strtotime($item->birth_day))}}
                            </div>
                            <div class="mt-1">
                                #Chiều cao: {{ $item->height }} cm
                            </div>
                            <div class="mt-1">
                                #Cân nặng: {{ $item->weight }} kg
                            </div>
                            <div class="mt-1">
                                #Quê quán: {{ $item->address }}
                            </div>
                        </td>
                        <td class="text-center">{{ $item->shirt_number }}</td>
                        <td>{{ $item->position }}</td>
                        <td>{{ $item->team }}</td>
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
