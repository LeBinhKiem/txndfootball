<form class="admin-edit-form" method="post" action="{{ $action }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group {{ has_error($errors,"name") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-name">Tên cầu thủ <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <input id="field-name" class="form-control form-control-sm" name="name" type="text" placeholder="Nhập tên"
                       value="{{ old_input("name",$item ?? []) }}">
                {!! get_error($errors,"name") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"avatar") }}">
        <div class="row">
            <div class="col-lg-2 col-sm-12">
                <b class="form-text mb-2">Ảnh</b>
            </div>
            <div class="col-lg-10 col-sm-12">
                <label class="btn btn-success" for="avatar">
                    Chọn ảnh
                </label>
                <input class="form-control form-control-sm hide" id="avatar" name="avatar"
                       type="file"
                       onchange="document.getElementById('img-preview').src = window.URL.createObjectURL(this.files[0])"
                       value="">
                       {!! get_error($errors,"avatar") !!}
                <br>
                <img id="img-preview" alt="Xem trước ảnh" class=""
                     onerror="this.onerror=null;this.src='{{ asset("images/image-default.jpg") }}';"
                     src="{{ render_url_upload($item->avatar ?? "") }}" width="250" height="200">
                    
            </div>
        </div>
    </div>
    @if($type != "create")
        <input type="hidden" name="id" value="{{ $item->id }}">
    @endif

    <div class="form-group {{ has_error($errors,"shirt_number") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-shirt_number">Số áo <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <input id="field-shirt_number" class="form-control form-control-sm" name="shirt_number" type="text" placeholder="Số áo"
                       value="{{ old_input("shirt_number",$item ?? []) }}">
                {!! get_error($errors,"shirt_number") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"birth_day") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="birth_day_choose">Sinh nhật  <span class="text-danger">*</span></label> (dd/mm/yyyy)
            </div>
            <div class="col-10">
                @php($birthDay = old('birth_day', $item->birth_day ?? null))
                <input class="form-control form-control-sm" id="birth_day" type="text" readonly="readonly" placeholder="Sinh nhật"
                       value="{{ $birthDay ? date('d/m/Y', strtotime($birthDay)) : '' }}">
                <input name="birth_day" id="birth_day_value" type="hidden"
                       value="{{ $birthDay ? date('Y-m-d', strtotime($birthDay)) : '' }}">
                <br>
                <input class="form-control form-control-sm" id="birth_day_choose" type="date" placeholder="Chọn sinh nhật"
                       value="{{ $birthDay ? date('Y-m-d', strtotime($birthDay)) : '' }}">
                {!! get_error($errors,"birth_day") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"height") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-height">Chiều cao <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <input id="field-height" class="form-control form-control-sm" name="height" type="number" placeholder="Chiều cao"
                       value="{{ old_input("height",$item ?? 0) }}">
                {!! get_error($errors,"height") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"weight") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-weight">Cân nặng <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <input id="field-weight" class="form-control form-control-sm" name="weight" type="number" placeholder="Cân nặng"
                       value="{{ old_input("weight",$item ?? []) }}">
                {!! get_error($errors,"weight") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"address") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-address">Quê quán <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <textarea id="field-address" class="form-control form-control-sm" name="address" placeholder="Địa chỉ"
                >{{ old_input("address",$item ?? []) }}</textarea>
                {!! get_error($errors,"address") !!}
            </div>
        </div>
    </div>

    <div class="form-group {{ has_error($errors,"position") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-position">Vị trí <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <select id="field-position" class="form-control form-control-sm" name="position">
                    <option value="">--Chọn vị trí--</option>
                    @foreach(\Modules\Products\Enums\PlayerEnum::POSITION as $index => $value)
                        <option
                                {{ old_input("position", $item ?? []) == $value ? "selected" : "" }}
                                value="{{ $value }}">{{ $value }}
                        </option>
                    @endforeach
                </select>
                {!! get_error($errors,"position") !!}
            </div>
        </div>
    </div>
    <div class="form-group {{ has_error($errors,"team") }}">
        <div class="row">
            <div class="col-2">
                <label class="form-text mb-2" for="field-team">Team <span class="text-danger">*</span></label>
            </div>
            <div class="col-10">
                <select id="field-team" class="form-control form-control-sm" name="team">
                    <option value="">--Chọn team--</option>
                    @foreach(\Modules\Products\Enums\PlayerEnum::TEAM as $index => $value)
                        <option
                                {{ old_input("team", $item ?? []) == $value ? "selected" : "" }}
                                value="{{ $value }}">{{ $value }}
                        </option>
                    @endforeach
                </select>
                {!! get_error($errors,"team") !!}
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="row">
            <div class="col-2">
                <b class="form-text mb-2">Sau khi lưu</b>
            </div>
            <div class="col-10 form-inline">
                <div class="form-check">
                    <input class="form-check-input" name="rdo_option" checked type="radio" value="0" id="continuce">
                    <label class="form-check-label ms-1" for="continuce">
                        Tiếp tục
                    </label>
                </div>
                <div class="form-check ms-3">
                    <input class="form-check-input" name="rdo_option" type="radio" value="1" id="returnList">
                    <label class="form-check-label ms-1" for="returnList">
                        Trở về danh sách
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-2"></div>
        <div class="col-10">
            @if($type == "create")
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fa-solid fa-filter"></i>
                    Thêm
                </button>
            @else
                <button type="submit" class="btn btn-primary btn-md">
                    <i class="fa-solid fa-filter"></i>
                    Cập nhật
                </button>
            @endif

            <a href="{{ route("get.players.index") }}" class="btn btn-light "><i
                        class="fa-solid fa-rotate-left"></i> Trở
                về danh sách</a>
        </div>
    </div>
</form>
<script>
    document.getElementById('birth_day_choose').addEventListener('change', function() {
        var birthDayChooseValue = this.value;
        var dateParts = birthDayChooseValue.split('-');
        document.getElementById('birth_day').value = birthDayChooseValue
            ? dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0]
            : '';
        document.getElementById('birth_day_value').value = birthDayChooseValue;
    });
</script>
