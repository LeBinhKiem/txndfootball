@php
    $user = get_user();
    $accountIsCurrent = site_route_is('get.auth_user.*', 'get.user.*', 'get.sell.order');
    $accountName = empty($user) ? site_t('Tài khoản') : ($user->full_name ?: $user->name);
@endphp

<div class="site-account site-dropdown {{ $accountIsCurrent ? 'is-current' : '' }}">
    <button class="site-action site-account-toggle" type="button" aria-label="{{ $accountName }}"
            aria-expanded="false" aria-controls="account-submenu">
        @if(empty($user))
            <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
            <span class="site-action__label">{{ site_t('Tài khoản') }}</span>
        @else
            <span class="site-account-toggle__avatar">
                <img src="{{ render_url_upload($user->logo) }}"
                     alt="" width="28" height="28"
                     onerror="this.onerror=null;this.src='{{ asset('images/avatar-default-small.webp') }}';">
            </span>
            <span class="site-action__label site-account-toggle__name">{{ limit_text($accountName, 18) }}</span>
        @endif
        <i class="site-action__chevron fa-solid fa-chevron-down" aria-hidden="true"></i>
    </button>

    <ul class="site-submenu" id="account-submenu" aria-label="{{ site_t('Menu Tài khoản') }}">
        @if(empty($user))
            <li>
                <a href="{{ route('get.auth_user.login') }}"
                   @if(site_route_is('get.auth_user.login')) aria-current="page" @endif>
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                    {{ site_t('Đăng nhập') }}
                </a>
            </li>
            <li>
                <a href="{{ route('get.auth_user.register') }}"
                   @if(site_route_is('get.auth_user.register')) aria-current="page" @endif>
                    <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                    {{ site_t('Đăng ký tài khoản') }}
                </a>
            </li>
        @else
            <li>
                <a href="{{ route('get.user.profile') }}"
                   @if(site_route_is('get.user.profile')) aria-current="page" @endif>
                    <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                    {{ site_t('Thông tin tài khoản') }}
                </a>
            </li>
            <li>
                <a href="{{ route('get.sell.order') }}"
                   @if(site_route_is('get.sell.order')) aria-current="page" @endif>
                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                    {{ site_t('Quản lý đơn hàng') }}
                </a>
            </li>
            @if($user->status != 0)
                <li>
                    <a href="{{ route('get.user.notifications') }}"
                       @if(site_route_is('get.user.notifications')) aria-current="page" @endif>
                        <i class="fa-regular fa-bell" aria-hidden="true"></i>
                        {{ site_t('Thông báo tài khoản') }}
                    </a>
                </li>
            @endif
            <li>
                <a href="{{ route('get.auth_user.logout') }}">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                    {{ site_t('Đăng xuất') }}
                </a>
            </li>
        @endif
    </ul>
</div>
