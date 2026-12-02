@extends('base::layouts.master')

@section('content')
    @php
        $tab = ($query['tab'] ?? null) === 'change-password' ? 'change-password' : 'infor';
        $personalInfo = [
            'ID tài khoản' => $admin->id,
            'Họ và tên' => $admin->name,
            'Số điện thoại' => $admin->phone_number,
            'Skype' => $admin->skype,
            'Giới tính' => \Modules\Accounts\Models\Enums\AdminEnum::ARR_SEX[$admin->sex] ?? null,
        ];
    @endphp

    <div class="admin-profile">
        <aside class="admin-profile-sidebar" aria-label="Tài khoản quản trị">
            <div class="admin-profile-identity">
                <img class="admin-profile-avatar"
                     src="{{ $admin->logo ? render_url_upload($admin->logo) : asset('images/avatar-default-small.webp') }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/avatar-default-small.webp') }}';"
                     width="88" height="88" alt="">
                <strong>{{ $admin->name }}</strong>
                <span>{{ $admin->email }}</span>
                <span @class(['badge', 'bg-success' => $admin->status == 1, 'bg-danger' => $admin->status != 1])>
                    {{ $admin->status == 1 ? 'Đang hoạt động' : 'Đã khóa' }}
                </span>
                <form class="admin-edit-form admin-avatar-form" method="post" action="{{ route('post.admin.updateLogo') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <label for="avatar" class="btn btn-light"><i class="fa-solid fa-camera" aria-hidden="true"></i> Đổi ảnh đại diện</label>
                    <input id="avatar" type="file" name="file" class="hide" accept="image/*" onchange="if (this.files.length) this.form.submit()">
                </form>
            </div>
            <nav class="admin-profile-nav" aria-label="Cài đặt tài khoản">
                <a href="{{ route('get.admin.setting', ['tab' => 'infor']) }}" @if($tab === 'infor') aria-current="page" @endif>
                    <i class="fa-regular fa-user" aria-hidden="true"></i> Thông tin cá nhân
                </a>
                <a href="{{ route('get.admin.setting', ['tab' => 'change-password']) }}" @if($tab === 'change-password') aria-current="page" @endif>
                    <i class="fa-solid fa-key" aria-hidden="true"></i> Đổi mật khẩu
                </a>
            </nav>
        </aside>

        <section class="admin-profile-content">
            @if($tab === 'infor')
                <div id="infor-view">
                    <div class="admin-section-heading">
                        <h2>Thông tin cá nhân</h2>
                        <button type="button" class="btn btn-light edit-infor" aria-controls="form-infor">
                            <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Chỉnh sửa
                        </button>
                    </div>
                    <dl class="admin-profile-details">
                        @foreach($personalInfo as $label => $value)
                            <div>
                                <dt>{{ $label }}</dt>
                                <dd>{{ $value ?: 'Chưa cập nhật' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
                <form id="form-infor" class="admin-edit-form hide" method="post" action="{{ route('post.admin.update') }}">
                    <div class="admin-section-heading"><h2>Chỉnh sửa thông tin cá nhân</h2></div>
                    <div class="form-group">
                        <label for="profile-name" class="form-text mb-2">Họ và tên</label>
                        <input class="form-control" id="profile-name" name="name" type="text" autocomplete="name" value="{{ $admin->name }}">
                    </div>
                    <div class="form-group">
                        <label for="profile-phone" class="form-text mb-2">Số điện thoại</label>
                        <input class="form-control" id="profile-phone" name="phone_number" type="tel" autocomplete="tel" value="{{ $admin->phone_number }}">
                    </div>
                    <div class="form-group">
                        <label for="profile-skype" class="form-text mb-2">Skype</label>
                        <input class="form-control" id="profile-skype" name="skype" type="text" value="{{ $admin->skype }}">
                    </div>
                    <div class="form-group">
                        <label for="profile-sex" class="form-text mb-2">Giới tính</label>
                        <select class="form-select" id="profile-sex" name="sex">
                            <option value="">Chọn giới tính</option>
                            @foreach(\Modules\Accounts\Models\Enums\AdminEnum::ARR_SEX as $id => $value)
                                <option {{ selectedCompareValue($id, $admin->sex) }} value="{{ $id }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-filter-actions">
                        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        <button type="button" class="btn btn-light btn-exit">Hủy</button>
                    </div>
                </form>
            @else
                <div class="admin-section-heading">
                    <div>
                        <h2>Đổi mật khẩu</h2>
                        <p>Nhập mật khẩu hiện tại và mật khẩu mới của bạn.</p>
                    </div>
                </div>
                <form id="form-change-password" class="admin-edit-form" method="post" action="{{ route('post.admin.updatePasswordMyAccount') }}">
                    <div class="form-group">
                        <label for="current-password" class="form-text mb-2">Mật khẩu hiện tại</label>
                        <input class="form-control" id="current-password" type="password" name="old_password" autocomplete="current-password">
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-text mb-2">Mật khẩu mới</label>
                        <input class="form-control" id="password" type="password" name="new_password" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="confirm-password" class="form-text mb-2">Nhập lại mật khẩu mới</label>
                        <input class="form-control" id="confirm-password" type="password" name="new_password_again" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật mật khẩu</button>
                </form>
            @endif
        </section>
    </div>
@endsection

@section('script')
    <script>
        const URL_UPDATE_ADMIN = '{{ route("post.admin.update") }}';
        const URL_UPDATE_PASSWORD_ADMIN = '{{ route("post.admin.updatePasswordMyAccount") }}';
    </script>
    <script src="{{ asset('plugins/jquery/jquery-validate.js') }}"></script>
    <script src="{{ asset('vendor/accounts/js/admin-setting.js') }}?v={{ filemtime(public_path('vendor/accounts/js/admin-setting.js')) }}"></script>
@endsection
