<header class="admin-topbar">
    <div class="admin-topbar-inner">
        <button class="admin-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#admin-sidebar"
                aria-controls="admin-sidebar" aria-label="Mở menu quản trị">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <nav class="admin-crumbs" aria-label="Vị trí trang">
            <ol>
                <li><a href="{{ route('get.home.index') }}">Quản trị</a></li>
                @if($pageAction !== 'index' && $pageAction !== 'setting')
                    <li class="admin-crumb-parent"><a href="{{ route($sectionRoute) }}">{{ $sectionLabel }}</a></li>
                @endif
                <li aria-current="page">{{ $pageTitle }}</li>
            </ol>
        </nav>
        <div class="admin-topbar-actions">
            <a class="admin-public-link" href="{{ route('get.sell.index') }}" aria-label="Xem website câu lạc bộ">
                <i class="fa-solid fa-globe" aria-hidden="true"></i>
                <span>Xem website</span>
            </a>
            <div class="dropdown">
                <button class="admin-account-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Tài khoản của {{ $admin->name }}">
                    <img src="{{ $admin->logo ? render_url_upload($admin->logo) : asset('images/avatar-default-small.webp') }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/avatar-default-small.webp') }}';"
                         width="36" height="36" alt="">
                    <span>{{ $admin->name }}</span>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end admin-account-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('get.admin.setting', ['tab' => 'infor']) }}">
                            <i class="fa-solid fa-gear" aria-hidden="true"></i> Tài khoản của tôi
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('get.auth.logout') }}">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Đăng xuất
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
