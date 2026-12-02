@extends('sell::layouts.master')

@php
    $organizationName = $contactInfo->name ?? site_t('Câu lạc bộ bóng đá Thép Xanh Nam Định');
    $rawContact = trim((string) ($contactInfo->contact ?? ''));
    $officeAddress = trim((string) ($contactInfo->address ?? ''));

    preg_match('/(?:\+?84|0)[0-9 .-]{8,14}/', $rawContact, $phoneMatches);
    preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $rawContact, $emailMatches);

    $phone = isset($phoneMatches[0]) ? preg_replace('/[^0-9+]/', '', $phoneMatches[0]) : '0326095000';
    $email = $emailMatches[0] ?? 'clbbdnamdinh@gmail.com';
    $displayAddress = site_t($officeAddress ?: 'Đường Đặng Xuân Thiều, phường Vị Hoàng, Nam Định, Việt Nam');
    $stadiumName = site_t('Sân vận động Thiên Trường');
    $stadiumAddress = site_t('Đường Đặng Xuân Thiều, Nam Định, Việt Nam');
    $mapQuery = rawurlencode($stadiumName . ', ' . $stadiumAddress);
    $mapEmbedUrl = 'https://www.google.com/maps?q=' . $mapQuery . '&output=embed';
    $embeddedMapPageUrl = route('get.contact.index') . '#stadium-map';
    $pageTitle = site_t('Liên hệ Câu lạc bộ Thép Xanh Nam Định');
    $pageDescription = site_t('Thông tin liên hệ chính thức, hotline, email, địa chỉ văn phòng và bản đồ Sân vận động Thiên Trường của Câu lạc bộ Thép Xanh Nam Định.');
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'SportsOrganization',
        'name' => $organizationName,
        'url' => route('get.sell.index'),
        'logo' => asset('storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png'),
        'email' => $email,
        'telephone' => $phone,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $displayAddress,
            'addressCountry' => 'VN',
        ],
        'location' => [
            '@type' => 'StadiumOrArena',
            'name' => $stadiumName,
            'address' => $stadiumAddress,
            'hasMap' => $embeddedMapPageUrl,
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => $phone,
            'email' => $email,
            'contactType' => 'customer service',
            'availableLanguage' => ['Vietnamese'],
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', route('get.contact.index'))
@section('robots', 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ route('get.contact.index') }}">
    <meta property="og:image" content="{{ asset('images/background_home.jpg') }}">
    <meta property="og:image:alt" content="{{ site_t('Đội bóng Thép Xanh Nam Định tại Sân vận động Thiên Trường') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ asset('images/background_home.jpg') }}">
    <script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('content')
    <div class="club-contact-page">
        <header class="club-contact-hero"
                style="--contact-hero-image: url('{{ asset('images/background_home.webp') }}')">
            <div class="container club-contact-hero__inner">
                <nav class="club-contact-breadcrumb" aria-label="{{ site_t('Đường dẫn') }}">
                    <a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">{{ site_t('Liên hệ') }}</span>
                </nav>

                <div class="club-contact-hero__content">
                    <span class="club-contact-hero__eyebrow">
                        <i class="fa-regular fa-futbol" aria-hidden="true"></i>
                        {{ site_t('Kết nối cùng đội bóng Thành Nam') }}
                    </span>
                    <h1 id="contact-heading">{{ site_t('Liên hệ Thép Xanh Nam Định') }}</h1>
                    <p>{{ site_t('Chúng tôi luôn sẵn sàng tiếp nhận thông tin và đồng hành cùng người hâm mộ, đối tác và cộng đồng bóng đá.') }}</p>
                </div>
            </div>
        </header>

        <main aria-labelledby="contact-heading">
            <section class="container club-contact-channels" aria-labelledby="contact-channel-heading">
                <div class="club-contact-section-heading">
                    <div>
                        <span>{{ site_t('Kênh liên hệ chính thức') }}</span>
                        <h2 id="contact-channel-heading">{{ site_t('Chúng tôi có thể hỗ trợ bạn') }}</h2>
                    </div>
                    <p>{{ site_t('Lựa chọn kênh phù hợp để kết nối nhanh với đội ngũ câu lạc bộ.') }}</p>
                </div>

                <div class="club-contact-channel-grid">
                    <article class="club-contact-channel">
                        <span class="club-contact-channel__icon">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        </span>
                        <small>Hotline</small>
                        <h3>{{ site_t('Gọi trực tiếp') }}</h3>
                        <p>{{ site_t('Trao đổi nhanh với bộ phận phụ trách của câu lạc bộ.') }}</p>
                        <a href="tel:{{ $phone }}">
                            {{ $phone }}
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>

                    <article class="club-contact-channel">
                        <span class="club-contact-channel__icon">
                            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        </span>
                        <small>Email</small>
                        <h3>{{ site_t('Gửi thư điện tử') }}</h3>
                        <p>{{ site_t('Dành cho đề nghị hợp tác, truyền thông và hỗ trợ chung.') }}</p>
                        <a href="mailto:{{ $email }}">
                            {{ $email }}
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>

                    <article class="club-contact-channel">
                        <span class="club-contact-channel__icon">
                            <i class="fa-solid fa-building" aria-hidden="true"></i>
                        </span>
                        <small>{{ site_t('Văn phòng câu lạc bộ') }}</small>
                        <h3>{{ site_t('Địa chỉ liên hệ') }}</h3>
                        <p>{{ $displayAddress }}</p>
                        <a href="#stadium-map">
                            {{ site_t('Xem bản đồ ngay trên trang') }}
                            <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>
            </section>

            <section class="club-contact-info" aria-labelledby="official-contact-heading">
                <div class="container club-contact-info__grid">
                    <div class="club-contact-info__brand">
                        <img src="{{ asset('storage/uploads/Logo_CLB_TXNĐ_(3_sao)-1793072969.png') }}"
                             alt="{{ site_t('Logo Câu lạc bộ bóng đá Thép Xanh Nam Định') }}"
                             loading="lazy" decoding="async">
                        <span>{{ site_t('Câu lạc bộ bóng đá') }}</span>
                        <h2 id="official-contact-heading">{{ $organizationName }}</h2>
                        <p>{{ site_t('Kênh tiếp nhận thông tin chính thức của đội bóng Thành Nam.') }}</p>
                    </div>

                    <div class="club-contact-info__details">
                        <div>
                            <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                            <p>
                                <small>{{ site_t('Văn phòng') }}</small>
                                <strong>{{ $displayAddress }}</strong>
                            </p>
                        </div>
                        <div>
                            <span><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                            <p>
                                <small>{{ site_t('Điện thoại') }}</small>
                                <a href="tel:{{ $phone }}">{{ $phone }}</a>
                            </p>
                        </div>
                        <div>
                            <span><i class="fa-regular fa-envelope" aria-hidden="true"></i></span>
                            <p>
                                <small>Email</small>
                                <a href="mailto:{{ $email }}">{{ $email }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="stadium-map" class="container club-contact-map-section"
                     aria-labelledby="stadium-map-heading">
                <div class="club-contact-map-copy">
                    <span class="club-contact-map-copy__eyebrow">
                        <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i>
                        {{ site_t('Sân nhà của đội bóng') }}
                    </span>
                    <h2 id="stadium-map-heading">{{ site_t('Sân vận động Thiên Trường') }}</h2>
                    <p class="club-contact-map-copy__lead">{{ site_t('“Chảo lửa” Thành Nam – nơi hội tụ niềm tin, tình yêu và những khoảnh khắc đáng nhớ của người hâm mộ bóng đá Nam Định.') }}</p>

                    <div class="club-contact-map-address">
                        <span><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i></span>
                        <p>
                            <small>{{ site_t('Vị trí sân vận động') }}</small>
                            <strong>{{ $stadiumAddress }}</strong>
                        </p>
                    </div>
                    <p class="club-contact-map-hint">
                        <i class="fa-regular fa-hand-pointer" aria-hidden="true"></i>
                        {{ site_t('Kéo, phóng to hoặc thu nhỏ bản đồ trực tiếp tại đây để xem vị trí sân.') }}
                    </p>
                </div>

                <div class="club-contact-map-frame">
                    <iframe src="{{ $mapEmbedUrl }}"
                            title="{{ site_t('Bản đồ vị trí Sân vận động Thiên Trường') }}"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </section>
        </main>
    </div>
@endsection
