<nav class="account-nav" aria-label="{{ site_t('Cài đặt tài khoản') }}">
    <ul>
        @foreach(\Modules\Accounts\Models\Enums\UserEnum::configTab as $tab)
            <li>
                <a href="{{ route($tab['route']) }}" @if(site_route_is($tab['route'])) aria-current="page" @endif>
                    <i class="{{ $tab['icon'] }}" aria-hidden="true"></i>
                    <span>{{ site_t($tab['text']) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
