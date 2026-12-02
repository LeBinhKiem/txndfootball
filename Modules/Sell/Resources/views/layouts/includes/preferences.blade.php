<div class="site-preferences">
    <div class="site-language" role="group" aria-label="{{ site_t('Ngôn ngữ') }}">
        @foreach(['vi' => 'Tiếng Việt', 'en' => 'English'] as $language => $name)
            <a href="{{ \App\Support\SiteLocale::url($language) }}"
               lang="{{ $language }}" hreflang="{{ $language }}" aria-label="{{ $name }}"
               @if(app()->getLocale() === $language) aria-current="true" @endif>
                {{ strtoupper($language) }}
            </a>
        @endforeach
    </div>
    <button class="site-theme-toggle" type="button" data-site-theme-toggle hidden
            aria-label="{{ site_t('Chế độ tối') }}" title="{{ site_t('Chế độ tối') }}" aria-pressed="false">
        <span class="site-theme-icon" aria-hidden="true">
            <i class="fa-solid fa-moon site-theme-icon--moon"></i>
            <i class="fa-solid fa-sun site-theme-icon--sun"></i>
        </span>
        <span class="site-theme-label site-theme-label--dark">{{ site_t('Tối') }}</span>
        <span class="site-theme-label site-theme-label--light">{{ site_t('Sáng') }}</span>
    </button>
</div>
