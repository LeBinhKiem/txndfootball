@extends('sell::layouts.master')

@php
    $isPlayer = $position === 'player';
    $pageTitle = $isPlayer ? site_t('Cầu thủ đội 1 Thép Xanh Nam Định') : site_t('Ban huấn luyện Thép Xanh Nam Định');
    $pageDescription = $isPlayer
        ? site_t('Danh sách cầu thủ đội 1 Thép Xanh Nam Định theo vị trí thi đấu, cùng số áo và thông tin từng cầu thủ.')
        : site_t('Tìm hiểu ban huấn luyện và đội ngũ quản lý Thép Xanh Nam Định cùng vai trò, hình ảnh và thông tin từng thành viên.');
    $pageUrl = $isPlayer ? route('get.formation.player') : route('get.formation.coaches');
    $pageImage = asset('images/background_home.jpg');
    $groups = $isPlayer ? $items->groupBy('position') : collect();
    $listItems = [];
    foreach ($items as $index => $item) {
        $birthDate = !empty($item->birth_day) && strtotime($item->birth_day)
            ? date('Y-m-d', strtotime($item->birth_day))
            : null;
        $listItems[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => array_filter([
                '@type' => 'Person',
                'name' => $item->name,
                'jobTitle' => site_t($item->position ?? ''),
                'image' => !empty($item->avatar) ? render_url_upload($item->avatar) : null,
                'birthDate' => $birthDate,
                'memberOf' => [
                    '@type' => 'SportsTeam',
                    'name' => 'Thép Xanh Nam Định',
                    'url' => route('get.sell.index'),
                ],
            ]),
        ];
    }
    $rosterSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => site_t('Trang chủ'), 'item' => route('get.sell.index')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $isPlayer ? site_t('Cầu thủ') : site_t('Ban huấn luyện'), 'item' => $pageUrl],
                ],
            ],
            [
                '@type' => 'CollectionPage',
                '@id' => $pageUrl . '#webpage',
                'url' => $pageUrl,
                'name' => $pageTitle,
                'description' => $pageDescription,
                'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $listItems],
            ],
        ],
    ];
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $pageUrl)
@section('robots', $items->isEmpty() ? 'noindex, follow' : 'index, follow, max-image-preview:large')
@section('head')
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }} | Thép Xanh Nam Định FC">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:alt" content="{{ site_t('Đội bóng Thép Xanh Nam Định tại Sân vận động Thiên Trường') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }} | Thép Xanh Nam Định FC">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <script type="application/ld+json">{!! json_encode($rosterSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/roster.css') }}?v={{ filemtime(public_path('css/roster.css')) }}">
@endsection

@section('content')
    <div class="club-roster">
        <header class="club-roster-hero">
            <div class="container">
                <nav class="club-roster-breadcrumb" aria-label="{{ site_t('Đường dẫn trang') }}">
                    <ol>
                        <li><a href="{{ route('get.sell.index') }}">{{ site_t('Trang chủ') }}</a></li>
                        <li aria-current="page">{{ $isPlayer ? site_t('Cầu thủ') : site_t('Ban huấn luyện') }}</li>
                    </ol>
                </nav>
                <span class="club-roster-hero__eyebrow">{{ site_t('Đội bóng Thành Nam') }}</span>
                <h1>{{ $isPlayer ? site_t('Cầu thủ đội 1') : site_t('Ban huấn luyện') }}</h1>
                <p>{{ $isPlayer
                    ? site_t('Khám phá những gương mặt trong đội hình Thép Xanh Nam Định theo từng vị trí trên sân.')
                    : site_t('Gặp gỡ đội ngũ quản lý và chuyên môn đồng hành cùng Thép Xanh Nam Định.') }}</p>
            </div>
        </header>

        <div class="container club-roster-main">
            <nav class="club-roster-tabs" aria-label="{{ site_t('Xem thành viên câu lạc bộ') }}">
                <a href="{{ route('get.formation.coaches') }}" @if(!$isPlayer) aria-current="page" @endif>
                    <i class="fa-solid fa-user-tie" aria-hidden="true"></i> {{ site_t('Ban huấn luyện') }}
                </a>
                <a href="{{ route('get.formation.player') }}" @if($isPlayer) aria-current="page" @endif>
                    <i class="fa-solid fa-people-group" aria-hidden="true"></i> {{ site_t('Cầu thủ đội 1') }}
                </a>
            </nav>

            <section aria-labelledby="roster-list-title">
                <div class="club-roster-heading">
                    <div>
                        <span class="club-roster-heading__eyebrow">{{ $isPlayer ? site_t('Đội hình thi đấu') : site_t('Đội ngũ câu lạc bộ') }}</span>
                        <h2 id="roster-list-title">{{ $isPlayer ? site_t('Danh sách cầu thủ') : site_t('Những người dẫn dắt đội bóng') }}</h2>
                        <p>{{ $isPlayer ? site_t('Các cầu thủ được sắp xếp theo vị trí thi đấu.') : site_t('Thông tin của ban huấn luyện và đội ngũ quản lý.') }}</p>
                    </div>
                    <span class="club-roster-count">{{ $items->count() }} {{ site_t('thành viên') }}</span>
                </div>

                @if($items->isEmpty())
                    <div class="club-roster-empty">{{ site_t('Thông tin thành viên đang được cập nhật.') }}</div>
                @elseif($isPlayer)
                    <nav class="club-roster-positions" aria-label="{{ site_t('Chuyển nhanh theo vị trí') }}">
                        @foreach($groups as $role => $members)
                            <a href="#vi-tri-{{ \Illuminate\Support\Str::slug($role) }}">{{ site_t($role) }} ({{ $members->count() }})</a>
                        @endforeach
                    </nav>
                    @foreach($groups as $role => $members)
                        <section class="club-roster-group" id="vi-tri-{{ \Illuminate\Support\Str::slug($role) }}" aria-labelledby="group-title-{{ $loop->index }}">
                            <div class="club-roster-group__heading">
                                <h3 id="group-title-{{ $loop->index }}">{{ site_t($role) }}</h3>
                                <span>{{ $members->count() }} {{ site_t('cầu thủ') }}</span>
                            </div>
                            <div class="club-roster-grid">
                                @foreach($members as $item)
                                    @include('sell::pages.partials.roster-card', ['item' => $item, 'isPlayer' => true])
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                @else
                    <div class="club-roster-grid">
                        @foreach($items as $item)
                            @include('sell::pages.partials.roster-card', ['item' => $item, 'isPlayer' => false])
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
