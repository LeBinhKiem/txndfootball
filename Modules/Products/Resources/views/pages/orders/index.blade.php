@extends('base::layouts.master')
@section('content')
    <form method="get" class="admin-filter" aria-label="Lọc danh sách">
        <div class="admin-filter-field">
            <label for="filter-id">ID</label>
            <input type="text" class="form-control" id="filter-id" name="id" inputmode="numeric"
                   value="{{ form_query("id", $query) }}" placeholder="Nhập ID">
        </div>
        <div class="admin-filter-field">
            <label for="filter-name">Tên người đặt</label>
            <input type="text" class="form-control" id="filter-name" name="name"
                   value="{{ form_query("name", $query) }}" placeholder="Nhập tên">
        </div>
        <div class="admin-filter-field">
            <label for="filter-status">Trạng thái</label>
            <select class="form-select" id="filter-status" name="status">
                <option value="">Tất cả</option>
                @foreach(\Modules\Products\Enums\OrderEnum::ARR_STATUS as $index => $value)
                    <option {{ selectedCompareValue($query["status"] ?? [], $index) }}
                            value="{{ $index }}"> {{ $value["text"] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="admin-filter-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter" aria-hidden="true"></i> Lọc</button>
            <a href="{{ route('get.orders.index') }}" class="btn btn-light">Xóa lọc</a>
        </div>
    </form>

    <div class="admin-table-wrap" tabindex="0" role="region" aria-labelledby="page-title">
        <table class="table">
            <thead>
            <tr>
                <th scope="col" width="5%">ID</th>
                <th scope="col" class="text-center"><span class="visually-hidden">Thao tác</span></th>
                <th scope="col" width="35%">Người đặt</th>
                <th scope="col" width="10%">Phương thức</th>
                <th scope="col" width="15%" class="text-center">Tổng tiền</th>
                <th scope="col" class="text-center" width="15%">Trạng thái</th>
                <th scope="col" width="15%">Ngày tạo đơn</th>
            </tr>
            </thead>
            <tbody>
            @if(count($items) > 0)
                @php
                    $status = \Modules\Products\Enums\OrderEnum::ARR_STATUS;
                @endphp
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
                                        <a class="dropdown-item" href="{{ route("get.orders.detail", $item->id) }}"
                                           target="_blank"> <i class="fa-solid fa-eye"></i>
                                            Xem chi tiết</a>
                                    </li>
                                    @if($item->status == \Modules\Products\Enums\OrderEnum::WAITING_CONFIRM)
                                        <li>
                                            <form action="{{ route("post.orders.update") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="status"
                                                       value="{{ \Modules\Products\Enums\OrderEnum::CONFIRM }}">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fa-solid fa-check"></i>
                                                    <span>{{ $status[\Modules\Products\Enums\OrderEnum::CONFIRM]["textBtn"] }}</span>
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route("post.orders.update") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="status"
                                                       value="{{ \Modules\Products\Enums\OrderEnum::CANCEL }}">
                                                <button type="submit" class="dropdown-item"
                                                        data-confirm="Bạn có muốn hủy đơn hàng #{{ $item->id }}?"
                                                        data-confirm-action="Hủy đơn hàng">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    <span>{{ $status[\Modules\Products\Enums\OrderEnum::CANCEL]["textBtn"] }}</span>
                                                </button>
                                            </form>
                                        </li>
                                    @elseif($item->status == \Modules\Products\Enums\OrderEnum::CONFIRM)
                                        <li>
                                            <form action="{{ route("post.orders.update") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="status"
                                                       value="{{ \Modules\Products\Enums\OrderEnum::SUCCESS }}">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fa-solid fa-check"></i>
                                                    <span>{{ $status[\Modules\Products\Enums\OrderEnum::SUCCESS]["textBtn"] }}</span>
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route("post.orders.update") }}" method="post">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="status"
                                                       value="{{ \Modules\Products\Enums\OrderEnum::FAILURE }}">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    <span>{{ $status[\Modules\Products\Enums\OrderEnum::FAILURE]["textBtn"] }}</span>
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                        <td>
                            <div class="">
                                #Họ tên: {{ $item->name  }}
                            </div>
                            <div class="fs-12px">
                                #Số điện thoại: {{ $item->number_phone }}
                            </div>
                            <div class="fs-12px">
                                #Địa chỉ: {{ $item->address }}
                            </div>
                        </td>
                        <td class="text-center">
                            {{ $item->payment }}
                            @if($item->payment === 'MoMo')
                                <div class="small text-muted">Đối chiếu: {{ \Modules\Sell\Services\MomoQrService::reference((int) $item->id) }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            {{ number_format($item->total) }} VNĐ
                        </td>
                        <td class="text-center">
                            <span class="{{ $status[$item->status]["class"] }}">{{ $status[$item->status]["text"] }}</span>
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
