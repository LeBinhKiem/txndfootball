<aside class="offcanvas-lg offcanvas-start admin-sidebar" id="admin-sidebar" tabindex="-1" aria-labelledby="admin-sidebar-title">
    <div class="admin-brand-row">
        <a class="admin-brand" href="{{ route('get.home.index') }}">
            <img src="{{ $clubLogo }}" width="43" height="43" alt="">
            <span id="admin-sidebar-title">
                <strong>Thép Xanh Nam Định</strong>
                <small>Cổng quản trị</small>
            </span>
        </a>
        <button class="admin-nav-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#admin-sidebar" aria-label="Đóng menu">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <nav class="admin-nav" aria-label="Điều hướng quản trị">
        @foreach($adminNavigation as $group => $links)
            <div class="admin-nav-group">
                <p>{{ $group }}</p>
                <ul>
                    @foreach($links as $link)
                        @php
                            $route = 'get.' . $link['key'] . '.index';
                            $active = $sectionKey === $link['key'] && $pageAction !== 'setting';
                        @endphp
                        <li>
                            <a href="{{ route($route) }}" @class(['admin-nav-link', 'is-active' => $active])
                               @if(Route::is($route)) aria-current="page" @endif>
                                <i class="fa-solid {{ $link['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
    <div class="admin-sidebar-footer">
        <i class="fa-solid fa-lock" aria-hidden="true"></i>
        <span>Khu vực quản trị nội bộ</span>
    </div>
</aside>
