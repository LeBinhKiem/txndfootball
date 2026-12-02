@extends('base::layouts.master')
@section('content')
    <form class="admin-edit-form" action="{{ route("post.admin.updatePasswordBySuperAdmin") }}" method="post">
        @csrf
        <div class="form-group {{ has_error($errors,"new_password") }}">
            <div class="row">
                <div class="col-2">
                    <label class="form-text mb-2" for="field-new_password">Mật khẩu mới <span class="text-danger">*</span></label>
                </div>
                <div class="col-10">
                    <input id="field-new_password" class="form-control form-control-sm" name="new_password" type="password" autocomplete="new-password"
                           placeholder="Nhập mật khẩu mới">
                    <input class="form-control form-control-sm" name="id" type="hidden"
                           value="{{ $id }}">
                    <div class="text-sm text-danger mt-2 text-error-unique"></div>
                    {!! get_error($errors,"new_password") !!}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-10">
                <button type="submit" class="btn btn-primary btn-submit btn-md">
                    <i class="fa-solid fa-filter"></i>
                    Cập nhật
                </button>
                <a href="{{ route("get.admin.index") }}" class="btn btn-light">
                    <i class="fa-solid fa-rotate-left"></i>
                    Trở về danh sách
                </a>
            </div>
        </div>
    </form>
@endsection

