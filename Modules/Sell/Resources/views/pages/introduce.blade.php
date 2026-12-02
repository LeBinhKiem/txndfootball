@extends('sell::layouts.master')

@php
    $honourLabels = [
        'V&ocirc; địch:' => site_t('Vô địch') . ':',
        '&Aacute; qu&acirc;n:' => site_t('Á quân') . ':',
        'Hạng ba:' => site_t('Hạng ba') . ':',
        'Si&ecirc;u c&uacute;p Quốc gia:' => site_t('Siêu cúp Quốc gia') . ':',
        'C&uacute;p Quốc gia:' => site_t('Cúp Quốc gia') . ':',
        'Giải b&oacute;ng đ&aacute; hạng nh&igrave; quốc gia:' => site_t('Giải bóng đá hạng nhì quốc gia') . ':',
    ];
    $clubName = trim((string) ($info->name ?? '')) ?: site_t('Câu lạc bộ bóng đá Thép Xanh Nam Định');
    $pageUrl = route('get.introduce.index');
    $pageTitle = site_t('Giới thiệu') . ' ' . $clubName;
    $pageDescription = site_t('Tìm hiểu về') . ' ' . $clubName . site_t(': hành trình phát triển, bản sắc đội bóng, lịch sử và những thành tích nổi bật.');
    $logoUrl = !empty($info->logo) ? render_url_upload($info->logo) : null;
    $clubAddress = trim((string) ($info->address ?? ''));
    $clubContact = trim((string) ($info->contact ?? ''));
    preg_match('/(?:\+?84|0)[0-9 .-]{8,14}/', $clubContact, $phoneMatches);
    preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $clubContact, $emailMatches);
    $contactPhone = trim($phoneMatches[0] ?? '');
    $contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
    $contactEmail = $emailMatches[0] ?? '';
    $contactNotes = array_filter(preg_split('/\R/u', $clubContact, -1, PREG_SPLIT_NO_EMPTY), static function ($line) {
        return !preg_match('/^\h*(?:địa chỉ|dia chi)\h*:/iu', $line)
            && !preg_match('/(?:\+?84|0)[0-9 .-]{8,14}/', $line)
            && !preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $line);
    });
    $contactNote = trim(implode("\n", $contactNotes));
    $mapUrl = $clubAddress ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($clubAddress) : null;
    $introParagraphs = preg_split('/\R\s*\R/u', trim((string) ($info->introduce ?? '')), -1, PREG_SPLIT_NO_EMPTY);
    $historyParagraphs = preg_split('/\R\s*\R/u', trim((string) ($info->history ?? '')), -1, PREG_SPLIT_NO_EMPTY);
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => site_t('Trang chủ'), 'item' => route('get.sell.index')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => site_t('Giới thiệu'), 'item' => $pageUrl],
                ],
            ],
            array_filter([
                '@type' => 'SportsOrganization',
                '@id' => route('get.sell.index') . '#organization',
                'name' => $clubName,
                'url' => route('get.sell.index'),
                'logo' => $logoUrl,
            ]),
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $pageUrl)
@section('robots', 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ asset('images/background_home.jpg') }}">
    <meta property="og:image:alt" content="{{ site_t('Hình ảnh :name', ['name' => $clubName]) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('images/background_home.jpg') }}">
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('css')
    <style>
        .club-intro-page { background: var(--site-night-soft, #f3f7fb); color: var(--site-night-ink, #19324b); }
        .club-intro-hero { background-color: #0b2949; background-image: linear-gradient(90deg, rgba(6,29,53,.96) 0%, rgba(7,35,65,.83) 47%, rgba(8,36,67,.38) 100%), url('{{ asset('images/background_home.webp') }}'); background-position: center, center 47%; background-size: cover; color: #fff; min-height: 370px; }
        .club-intro-hero__inner { display: flex; flex-direction: column; justify-content: center; min-height: 370px; padding-bottom: 48px; padding-top: 28px; }
        .club-intro-breadcrumb ol { display: flex; flex-wrap: wrap; gap: 9px; list-style: none; margin: 0 0 44px; padding: 0; }
        .club-intro-breadcrumb li { color: #fff; font-size: 14px; }
        .club-intro-breadcrumb li + li::before { color: #c1d8ed; content: '/'; margin-right: 9px; }
        .club-intro-breadcrumb a { color: #fff; text-decoration: none; }
        .club-intro-breadcrumb a:hover { text-decoration: underline; }
        .club-intro-hero__eyebrow { color: #b9e0ff; display: block; font-size: 14px; font-weight: 800; letter-spacing: .09em; margin-bottom: 13px; text-transform: uppercase; }
        .club-intro-hero h1 { color: #fff; font-size: clamp(34px, 4.5vw, 56px); font-weight: 850; letter-spacing: -.035em; line-height: 1.12; margin: 0 0 16px; max-width: 750px; }
        .club-intro-hero__description { color: #e6f2fd; font-size: 18px; line-height: 1.6; margin: 0; max-width: 650px; }
        .club-intro-jump { align-items: center; background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dbe7f1); border-radius: 13px; box-shadow: 0 12px 28px rgba(24,60,93,.09); display: flex; flex-wrap: wrap; gap: 6px; margin-top: -29px; padding: 9px; position: relative; z-index: 1; }
        .club-intro-jump a { border-radius: 8px; color: var(--site-night-link, #245b94); display: inline-flex; font-size: 15px; font-weight: 700; padding: 12px 16px; text-decoration: none; }
        .club-intro-jump a:hover, .club-intro-jump a:focus-visible { background: var(--site-night-soft, #edf5fc); }
        .club-intro-section { scroll-margin-top: 105px; }
        .club-intro-overview { align-items: center; display: grid; gap: clamp(28px, 5vw, 72px); grid-template-columns: minmax(0, 1.5fr) minmax(250px, .7fr); padding-bottom: 72px; padding-top: 68px; }
        .club-intro-eyebrow { color: var(--site-night-link, #2a71b1); display: block; font-size: 16px; font-weight: 800; letter-spacing: .09em; margin-bottom: 10px; text-transform: uppercase; }
        .club-intro-section h2 { color: var(--site-night-ink, #17324e); font-size: clamp(27px, 3vw, 38px); font-weight: 850; letter-spacing: -.025em; line-height: 1.2; margin: 0 0 23px; }
        .club-intro-prose { color: var(--site-night-link, #344d65); font-size: 16px; line-height: 1.85; overflow-wrap: break-word; }
        .club-intro-prose p { margin: 0 0 18px; white-space: pre-line; }
        .club-intro-prose p:last-child { margin-bottom: 0; }
        .club-intro-identity { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dce7f0); border-radius: 18px; box-shadow: 0 18px 40px rgba(25,61,96,.09); padding: 28px; text-align: center; }
        .club-intro-identity__mark { align-items: center; background: var(--site-night-soft, #f1f7fd); border-radius: 14px; display: flex; justify-content: center; min-height: 220px; padding: 24px; }
        .club-intro-identity__mark img { height: 180px; max-width: 100%; object-fit: contain; width: 180px; }
        .club-intro-identity h3 { color: var(--site-night-ink, #17324e); font-size: 19px; font-weight: 800; line-height: 1.4; margin: 20px 0 5px; }
        .club-intro-identity p { color: var(--site-night-link, #668097); font-size: 14px; margin: 0; }
        .club-intro-details { background: var(--site-night-soft, #eaf2f9); border-top: 1px solid var(--site-night-border, #dce7f0); padding: 72px 0 80px; }
        .club-intro-details__heading { margin-bottom: 28px; }
        .club-intro-details__heading h2 { margin-bottom: 10px; }
        .club-intro-details__heading p { color: var(--site-night-link, #526b82); font-size: 16px; line-height: 1.6; margin: 0; }
        .club-intro-details__grid { display: grid; gap: 22px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .club-intro-detail { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dce7f0); border-radius: 18px; box-shadow: 0 14px 32px rgba(25,61,96,.06); display: flex; flex-direction: column; min-height: 260px; padding: 30px; }
        .club-intro-detail__icon { align-items: center; background: var(--site-night-soft, #e9f4ff); border-radius: 12px; color: var(--site-night-link, #2469a5); display: inline-flex; font-size: 21px; height: 48px; justify-content: center; margin-bottom: 22px; width: 48px; }
        .club-intro-detail h3 { color: var(--site-night-ink, #17324e); font-size: 22px; font-weight: 800; margin: 0 0 14px; }
        .club-intro-detail p { color: var(--site-night-link, #344d65); font-size: 16px; line-height: 1.75; margin: 0; overflow-wrap: anywhere; white-space: pre-line; }
        .club-intro-detail__links { display: grid; gap: 12px; }
        .club-intro-detail__links a { color: var(--site-night-link, #245b94); font-size: 16px; font-weight: 700; overflow-wrap: anywhere; text-decoration: none; }
        .club-intro-detail__links a:hover, .club-intro-detail__links a:focus-visible, .club-intro-detail__action:hover, .club-intro-detail__action:focus-visible { text-decoration: underline; }
        .club-intro-detail__links i { margin-right: 10px; width: 18px; }
        .club-intro-detail__note { margin-bottom: 16px !important; }
        .club-intro-detail__action { align-self: flex-start; color: var(--site-night-link, #245b94); font-size: 14px; font-weight: 800; margin-top: auto; padding-top: 22px; text-decoration: none; }
        .club-intro-detail__action i { margin-left: 6px; }
        .club-intro-history { background: var(--site-night-surface, #fff); border-top: 1px solid var(--site-night-border, #e4ecf3); padding: 72px 0 80px; }
        .club-intro-section-heading { margin-bottom: 30px; max-width: 780px; }
        .club-intro-section-heading h2 { margin-bottom: 0; }
        .club-intro-history__photos { display: grid; gap: 14px; grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr); grid-template-rows: repeat(2, 210px); margin-bottom: 44px; }
        .club-intro-history__photo { background: #17324e; border-radius: 16px; isolation: isolate; margin: 0; min-width: 0; overflow: hidden; position: relative; }
        .club-intro-history__photo--featured { grid-row: span 2; }
        .club-intro-history__photo::after { background: linear-gradient(180deg, transparent 38%, rgba(5, 22, 39, .86) 100%); content: ''; inset: 0; pointer-events: none; position: absolute; z-index: 0; }
        .club-intro-history__photo img { display: block; height: 100%; object-fit: cover; width: 100%; }
        .club-intro-history__photo figcaption { bottom: 0; color: #fff; font-size: 14px; font-weight: 600; left: 0; line-height: 1.45; padding: 30px 20px 18px; position: absolute; right: 0; z-index: 1; }
        .club-intro-history__photo--featured figcaption { font-size: 17px; padding: 40px 26px 24px; }
        .club-intro-history__photo figcaption strong { color: #a9d8ff; display: block; font-size: 13px; letter-spacing: .08em; margin-bottom: 3px; }
        .club-intro-history__photo figcaption a { color: inherit; text-decoration: underline; text-underline-offset: 2px; }
        .club-intro-history__photo figcaption a:focus-visible { outline: 2px solid var(--site-night-border, #fff); outline-offset: 3px; }
        .club-intro-history__story { margin: 0 auto; max-width: 850px; }
        .club-intro-history__story p { line-height: 1.9; margin-bottom: 22px; }
        .club-intro-history__story p:first-child { border-left: 3px solid #3271b5; color: var(--site-night-ink, #17324e); font-size: 18px; font-weight: 600; line-height: 1.75; padding-left: 22px; }
        .club-intro-achievements { padding: 72px 0 80px; }
        .club-intro-achievements__panel { background: var(--site-night-surface, #fff); border: 1px solid var(--site-night-border, #dbe7f1); border-radius: 16px; box-shadow: 0 14px 36px rgba(26,63,98,.06); padding: clamp(24px, 4vw, 42px); }
        .club-intro-richtext { color: var(--site-night-link, #344d65); font-size: 16px; line-height: 1.8; overflow-wrap: break-word; }
        .club-intro-richtext > :last-child { margin-bottom: 0; }
        .club-intro-richtext ul, .club-intro-richtext ol { padding-left: 25px; }
        .club-intro-richtext li { margin-bottom: 10px; }
        .club-intro-richtext img { height: auto; max-width: 100%; }
        .club-intro-richtext a { color: var(--site-night-link, #245b94); text-decoration: underline; }
        .club-intro-richtext table { display: block; max-width: 100%; overflow-x: auto; }
        .club-intro-next { align-items: center; background: #173f68; border-radius: 16px; color: #fff; display: flex; gap: 22px; justify-content: space-between; margin-bottom: 76px; padding: 28px 32px; }
        .club-intro-next h2 { color: #fff; font-size: 22px; font-weight: 800; margin: 0 0 5px; }
        .club-intro-next p { color: #d9eafd; margin: 0; }
        .club-intro-next a { background: var(--site-night-surface, #fff); border-radius: 9px; color: var(--site-night-ink, #173f68); flex: none; font-weight: 800; padding: 13px 18px; text-decoration: none; }
        .club-intro-next a:hover { background: var(--site-night-soft, #e5f2ff); }
        @media (max-width: 767px) {
            .club-intro-hero, .club-intro-hero__inner { min-height: 340px; }
            .club-intro-hero { background-position: center, 58% center; }
            .club-intro-breadcrumb ol { margin-bottom: 34px; }
            .club-intro-overview { gap: 32px; grid-template-columns: 1fr; padding-bottom: 54px; padding-top: 54px; }
            .club-intro-details { padding: 54px 0; }
            .club-intro-details__grid { grid-template-columns: 1fr; }
            .club-intro-history { padding: 54px 0; }
            .club-intro-history__photos { grid-template-rows: repeat(2, 170px); margin-bottom: 32px; }
            .club-intro-achievements { padding: 54px 0; }
            .club-intro-next { align-items: flex-start; flex-direction: column; margin-bottom: 54px; }
        }
        @media (max-width: 575px) {
            .club-intro-hero__inner { padding-bottom: 60px; }
            .club-intro-hero__description { font-size: 16px; }
            .club-intro-jump { flex-wrap: nowrap; margin-top: -26px; overflow-x: auto; white-space: nowrap; }
            .club-intro-jump a { flex: none; }
            .club-intro-history__photos { gap: 12px; grid-template-columns: 1fr; grid-template-rows: 270px repeat(2, 210px); }
            .club-intro-history__photo--featured { grid-row: auto; }
            .club-intro-history__photo figcaption { font-size: 14px; padding: 30px 18px 16px; }
            .club-intro-history__photo--featured figcaption { font-size: 15px; padding: 36px 18px 18px; }
            .club-intro-history__story p:first-child { font-size: 17px; padding-left: 16px; }
            .club-intro-next { padding: 24px; }
        }
    </style>
@endsection

@section('content')
    <div class="club-intro-page">
        <header class="club-intro-hero">
            <div class="container club-intro-hero__inner">
                <nav class="club-intro-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                        <li aria-current="page">{{ site_t('Giới thiệu') }}</li>
                    </ol>
                </nav>
                <div>
                    <span class="club-intro-hero__eyebrow">{{ site_t('Về câu lạc bộ') }}</span>
                    <h1>{{ $clubName }}</h1>
                    <p class="club-intro-hero__description">{{ site_t('Tìm hiểu hành trình phát triển, bản sắc và những dấu ấn của') }} {{ $clubName }}.</p>
                </div>
            </div>
        </header>

        <div class="container">
            <nav class="club-intro-jump" aria-label="{{ site_t('Nội dung trang giới thiệu') }}">
                <a href="#gioi-thieu">{{ site_t('Giới thiệu') }}</a>
                <a href="#lich-su">{{ site_t('Lịch sử') }}</a>
                <a href="#thanh-tich">{{ site_t('Thành tích') }}</a>
                <a href="#thong-tin">{{ site_t('Liên hệ') }}</a>
            </nav>

            <section id="gioi-thieu" class="club-intro-section club-intro-overview" aria-labelledby="club-intro-overview-title">
                <div>
                    <span class="club-intro-eyebrow">{{ site_t('Câu lạc bộ') }}</span>
                    <h2 id="club-intro-overview-title">{{ $clubName }}</h2>
                    <div class="club-intro-prose">
                        @forelse($introParagraphs as $paragraph)
                            @php($copy = site_t($paragraph))
                            <p lang="{{ $copy === $paragraph ? 'vi' : app()->getLocale() }}">{{ $copy }}</p>
                        @empty
                            <p>{{ site_t('Thông tin giới thiệu câu lạc bộ đang được cập nhật.') }}</p>
                        @endforelse
                    </div>
                </div>
                @if($logoUrl)
                    <aside class="club-intro-identity" aria-label="{{ site_t('Logo câu lạc bộ') }}">
                        <div class="club-intro-identity__mark">
                            <img src="{{ $logoUrl }}" alt="Logo {{ $clubName }}" width="180" height="180" loading="lazy" decoding="async">
                        </div>
                        <h3>{{ $clubName }}</h3>
                        <p>{{ site_t('Logo câu lạc bộ') }}</p>
                    </aside>
                @endif
            </section>

        </div>

        <section id="lich-su" class="club-intro-section club-intro-history" aria-labelledby="club-intro-history-title">
            <div class="container">
                <div class="club-intro-section-heading">
                    <span class="club-intro-eyebrow">{{ site_t('Hành trình đội bóng') }}</span>
                    <h2 id="club-intro-history-title">{{ site_t('Lịch sử hình thành và phát triển') }}</h2>
                </div>
                <div class="club-intro-history__photos" aria-label="{{ site_t('Hình ảnh các dấu mốc của câu lạc bộ') }}">
                    <figure class="club-intro-history__photo club-intro-history__photo--featured">
                        <img src="{{ asset('images/history-2024.jpg') }}" alt="{{ site_t('CLB Nam Định ăn mừng chức vô địch V.League mùa 2023/24') }}" width="2560" height="1707" loading="lazy" decoding="async">
                        <figcaption><strong>2024</strong>{{ site_t('Vô địch V.League sau 39 năm. Ảnh:') }} <a href="https://thanhnien.vn/vo-dich-v-league-voi-5-ti-tien-thuong-clb-nam-dinh-bat-ngo-nhan-them-mon-qua-quy-185240627063232241.htm" target="_blank" rel="noopener noreferrer">Thanh Niên</a>.</figcaption>
                    </figure>
                    <figure class="club-intro-history__photo">
                        <img src="{{ asset('images/history-2017-title.jpg') }}" alt="{{ site_t('CLB Nam Định nâng cúp vô địch hạng Nhất năm 2017') }}" width="1200" height="693" loading="lazy" decoding="async">
                        <figcaption><strong>2017</strong>{{ site_t('Vô địch hạng Nhất và trở lại V.League. Ảnh:') }} <a href="https://vpf.vn/thu-vien-anh/tong-hop-hinh-anh-trao-giai-cho-clb-nam-dinh-vo-dich-giai-hnqg-su-thien-thanh-2017/" target="_blank" rel="noopener noreferrer">VPF</a>.</figcaption>
                    </figure>
                    <figure class="club-intro-history__photo">
                        <img src="{{ asset('images/history-2017-supporters.jpg') }}" alt="{{ site_t('Cổ động viên Nam Định chia vui cùng đội bóng năm 2017') }}" width="1200" height="800" loading="lazy" decoding="async">
                        <figcaption><strong>{{ site_t('Người hâm mộ') }}</strong>{{ site_t('Chung vui với đội bóng ở mùa giải 2017. Ảnh:') }} <a href="https://vpf.vn/thu-vien-anh/tong-hop-hinh-anh-trao-giai-cho-clb-nam-dinh-vo-dich-giai-hnqg-su-thien-thanh-2017/" target="_blank" rel="noopener noreferrer">VPF</a>.</figcaption>
                    </figure>
                </div>
                <div class="club-intro-prose club-intro-history__story">
                    @forelse($historyParagraphs as $paragraph)
                        @php($copy = site_t($paragraph))
                            <p lang="{{ $copy === $paragraph ? 'vi' : app()->getLocale() }}">{{ $copy }}</p>
                    @empty
                        <p>{{ site_t('Thông tin lịch sử câu lạc bộ đang được cập nhật.') }}</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="thanh-tich" class="club-intro-section club-intro-achievements" aria-labelledby="club-intro-achievements-title">
            <div class="container">
                <div class="club-intro-section-heading">
                    <span class="club-intro-eyebrow">{{ site_t('Dấu ấn thi đấu') }}</span>
                    <h2 id="club-intro-achievements-title">{{ site_t('Thành tích và danh hiệu') }}</h2>
                </div>
                <div class="club-intro-achievements__panel club-intro-richtext">
                    @if(!empty($info->achievements))
                        {!! app()->getLocale() === 'en' ? strtr($info->achievements, $honourLabels) : $info->achievements !!}
                    @else
                        <p>{{ site_t('Thông tin thành tích câu lạc bộ đang được cập nhật.') }}</p>
                    @endif
                </div>
            </div>
        </section>

        <div class="container">
            <aside class="club-intro-next" aria-label="{{ site_t('Khám phá thêm về câu lạc bộ') }}">
                <div>
                    <h2>{{ site_t('Gặp gỡ đội hình') }} {{ $clubName }}</h2>
                    <p>{{ site_t('Khám phá các cầu thủ đang góp mặt trong đội hình.') }}</p>
                </div>
                <a href="{{ route('get.formation.player') }}">{{ site_t('Xem đội hình') }} <span aria-hidden="true">→</span></a>
            </aside>
        </div>

        <section id="thong-tin" class="club-intro-section club-intro-details" aria-labelledby="club-intro-details-title">
            <div class="container">
                <div class="club-intro-details__heading">
                    <span class="club-intro-eyebrow">{{ site_t('Kết nối cùng đội bóng') }}</span>
                    <h2 id="club-intro-details-title">{{ site_t('Thông tin và liên hệ') }}</h2>
                    <p>{{ site_t('Địa chỉ và các kênh liên hệ của câu lạc bộ.') }}</p>
                </div>
                <div class="club-intro-details__grid">
                    <article class="club-intro-detail">
                        <span class="club-intro-detail__icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                        <h3>{{ site_t('Địa chỉ') }}</h3>
                        <p>{{ site_t($clubAddress ?: 'Địa chỉ đang được cập nhật.') }}</p>
                        @if($mapUrl)
                            <a class="club-intro-detail__action" href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">{{ site_t('Xem trên bản đồ') }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                        @endif
                    </article>
                    <article class="club-intro-detail">
                        <span class="club-intro-detail__icon"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span>
                        <h3>{{ site_t('Liên hệ') }}</h3>
                        @if($contactNote)
                            <p class="club-intro-detail__note">{{ $contactNote }}</p>
                        @endif
                        @if($contactPhone || $contactEmail)
                            <div class="club-intro-detail__links">
                                @if($contactPhone)
                                    <a href="tel:{{ $contactPhoneHref }}"><i class="fa-solid fa-phone" aria-hidden="true"></i>{{ $contactPhone }}</a>
                                @endif
                                @if($contactEmail)
                                    <a href="mailto:{{ $contactEmail }}"><i class="fa-regular fa-envelope" aria-hidden="true"></i>{{ $contactEmail }}</a>
                                @endif
                            </div>
                        @elseif(!$contactNote)
                            <p>{{ site_t('Thông tin liên hệ đang được cập nhật.') }}</p>
                        @endif
                        <a class="club-intro-detail__action" href="{{ route('get.contact.index') }}">{{ site_t('Xem trang liên hệ') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </article>
                </div>
            </div>
        </section>
    </div>
@endsection
