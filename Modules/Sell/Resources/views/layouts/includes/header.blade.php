<header class="site-header">
    <a class="site-skip-link" href="#site-content">{{ site_t('Chuyển đến nội dung chính') }}</a>
    <div class="site-header__inner container">
        <a class="site-brand" href="{{ route('get.sell.index') }}" aria-label="{{ site_t('Trang chủ Thép Xanh Nam Định') }}">
            <img src="{{ render_url_upload($info->logo ?? '') }}" alt="" width="48" height="48"
                 onerror="this.onerror=null;this.src='{{ asset('storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png') }}';">
        </a>

        <div class="site-header__league" aria-hidden="true">
            <img class="site-header__league-wordmark" src="{{ asset('images/vleague-2026-27/wordmark.png') }}"
                 alt="" width="914" height="273">
            <span class="site-header__league-title">Vô địch Quốc gia LPBank 2026/27</span>
            <img class="site-header__league-trophy" src="{{ asset('images/vleague-2026-27/trophy.png') }}"
                 alt="" width="392" height="637">
        </div>

        <div class="site-header__actions">
            <div class="site-header__account">
                <a class="site-action {{ site_route_is('get.sell.cart') ? 'is-active' : '' }}"
                   href="{{ route('get.sell.cart') }}" aria-label="{{ site_t('Giỏ hàng') }}"
                   @if(site_route_is('get.sell.cart')) aria-current="page" @endif>
                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                </a>
                @if($showMemberNotifications)
                    @include('sell::layouts.includes.member_notifications')
                @endif
                @include('sell::layouts.includes._inc_dropdown_option')
            </div>
            @include('sell::layouts.includes.preferences')
            <button class="site-menu-toggle" type="button" aria-label="{{ site_t('Mở menu chính') }}"
                    data-open-label="{{ site_t('Mở menu chính') }}" data-close-label="{{ site_t('Đóng menu chính') }}"
                    aria-controls="site-navigation" aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav class="site-nav" id="site-navigation" aria-label="{{ site_t('Điều hướng chính') }}">
        <ul class="site-nav__list container">
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.sell.index') ? 'is-active' : '' }}"
                   href="{{ route('get.sell.index') }}"
                   @if(site_route_is('get.sell.index')) aria-current="page" @endif>
                    {{ site_t('Trang chủ') }}
                </a>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.introduce.index') ? 'is-active' : '' }}"
                   href="{{ route('get.introduce.index') }}"
                   @if(site_route_is('get.introduce.index')) aria-current="page" @endif>
                    {{ site_t('Giới thiệu') }}
                </a>
            </li>
            <li class="site-nav__item site-dropdown {{ site_route_is('get.formation.*') ? 'is-current' : '' }}">
                <div class="site-nav__parent">
                    <a class="site-nav__link" href="{{ route('get.formation.coaches') }}"
                       @if(site_route_is('get.formation.coaches')) aria-current="page" @endif>
                        {{ site_t('Đội hình') }}
                    </a>
                    <button class="site-submenu-toggle" type="button" aria-label="{{ site_t('Mở menu Đội hình') }}"
                            aria-expanded="false" aria-controls="formation-submenu">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </div>
                <ul class="site-submenu" id="formation-submenu" aria-label="{{ site_t('Menu Đội hình') }}">
                    <li>
                        <a href="{{ route('get.formation.coaches') }}"
                           @if(site_route_is('get.formation.coaches')) aria-current="page" @endif>
                            <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
                            {{ site_t('Ban huấn luyện') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('get.formation.player') }}"
                           @if(site_route_is('get.formation.player')) aria-current="page" @endif>
                            <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                            {{ site_t('Cầu thủ') }}
                        </a>
                    </li>
                </ul>
            </li>
            <li class="site-nav__item site-dropdown {{ site_route_is('get.match.*') ? 'is-current' : '' }}">
                <div class="site-nav__parent">
                    <a class="site-nav__link" href="{{ route('get.match.schedule') }}"
                       @if(site_route_is('get.match.schedule')) aria-current="page" @endif>
                        {{ site_t('Trận đấu') }}
                    </a>
                    <button class="site-submenu-toggle" type="button" aria-label="{{ site_t('Mở menu Trận đấu') }}"
                            aria-expanded="false" aria-controls="match-submenu">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </div>
                <ul class="site-submenu" id="match-submenu" aria-label="{{ site_t('Menu Trận đấu') }}">
                    <li>
                        <a href="{{ route('get.match.schedule') }}"
                           @if(site_route_is('get.match.schedule')) aria-current="page" @endif>
                            <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                            {{ site_t('Lịch thi đấu') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('get.match.result') }}"
                           @if(site_route_is('get.match.result')) aria-current="page" @endif>
                            <i class="fa-solid fa-futbol" aria-hidden="true"></i>
                            {{ site_t('Kết quả') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('get.match.rank') }}"
                           @if(site_route_is('get.match.rank')) aria-current="page" @endif>
                            <i class="fa-solid fa-ranking-star" aria-hidden="true"></i>
                            {{ site_t('Bảng xếp hạng') }}
                        </a>
                    </li>
                </ul>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link" href="https://datve.clbnamdinh.vn/" target="_blank"
                   rel="noopener noreferrer">
                    {{ site_t('Mua vé') }}
                </a>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.media.index') ? 'is-active' : '' }}"
                   href="{{ route('get.media.index') }}"
                   @if(site_route_is('get.media.index')) aria-current="page" @endif>
                    Media
                </a>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.sell.search', 'get.sell.detail') ? 'is-active' : '' }}"
                   href="{{ route('get.sell.search') }}"
                   @if(site_route_is('get.sell.search')) aria-current="page" @endif>
                    {{ site_t('Cửa hàng') }}
                </a>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.blog.*') ? 'is-active' : '' }}"
                   href="{{ route('get.blog.search') }}"
                   @if(site_route_is('get.blog.search')) aria-current="page" @endif>
                    {{ site_t('Tin tức') }}
                </a>
            </li>
            <li class="site-nav__item">
                <a class="site-nav__link {{ site_route_is('get.contact.index') ? 'is-active' : '' }}"
                   href="{{ route('get.contact.index') }}"
                   @if(site_route_is('get.contact.index')) aria-current="page" @endif>
                    {{ site_t('Liên hệ') }}
                </a>
            </li>
        </ul>
    </nav>
</header>
