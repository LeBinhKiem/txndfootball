@extends('base::layouts.master')

@section('content')
    @php
        $month = (int) $dataChart['monthCurrent'];
        $year = (int) $dataChart['yearCurrent'];
        $period = sprintf('%02d/%d', $month, $year);
        $metrics = [
            ['label' => 'Người dùng mới', 'value' => $userCreateInDay ?? 0, 'unit' => 'tài khoản', 'icon' => 'fa-user-plus', 'tone' => 'blue', 'route' => 'get.user.index'],
            ['label' => 'Đơn hàng', 'value' => $orderInDay ?? 0, 'unit' => 'đơn', 'icon' => 'fa-bag-shopping', 'tone' => 'gold', 'route' => 'get.orders.index'],
            ['label' => 'Doanh thu đơn thành công', 'value' => $orderTotalInDay ?? 0, 'unit' => '₫', 'icon' => 'fa-wallet', 'tone' => 'green', 'route' => 'get.orders.index'],
            ['label' => 'Bài viết mới', 'value' => $blogCreateInDay ?? 0, 'unit' => 'bài viết', 'icon' => 'fa-newspaper', 'tone' => 'violet', 'route' => 'get.blog.index'],
            ['label' => 'Video mới', 'value' => $mediaInDay ?? 0, 'unit' => 'video', 'icon' => 'fa-circle-play', 'tone' => 'rose', 'route' => 'get.medias.index'],
            ['label' => 'Cầu thủ trong hệ thống', 'value' => $playerInDay ?? 0, 'unit' => 'cầu thủ', 'icon' => 'fa-people-group', 'tone' => 'cyan', 'route' => 'get.players.index'],
        ];
        $quickLinks = [
            ['label' => 'Tạo bài viết', 'icon' => 'fa-pen-to-square', 'route' => 'get.blog.create'],
            ['label' => 'Thêm cầu thủ', 'icon' => 'fa-user-plus', 'route' => 'get.players.create'],
            ['label' => 'Thêm sản phẩm', 'icon' => 'fa-shirt', 'route' => 'get.products.create'],
            ['label' => 'Cập nhật thông tin CLB', 'icon' => 'fa-shield-halved', 'route' => 'get.info.index'],
        ];
    @endphp
    <section class="admin-hero" aria-labelledby="page-title">
        <div class="admin-hero-content">
            <p class="admin-hero-club">THÉP XANH NAM ĐỊNH FC</p>
            <h1 id="page-title">Tổng quan vận hành</h1>
            <p class="admin-hero-description">Theo dõi hoạt động của câu lạc bộ, nội dung website và cửa hàng trong một nơi.</p>
            <a class="admin-hero-link" href="{{ route('get.orders.index') }}">
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                Quản lý đơn hàng
            </a>
        </div>
    </section>

    <section class="admin-overview" aria-labelledby="admin-overview-title">
        <div class="admin-section-heading">
            <div>
                <h2 id="admin-overview-title">Thống kê hoạt động</h2>
                <p>Kỳ báo cáo <time datetime="{{ sprintf('%04d-%02d', $year, $month) }}">{{ $period }}</time></p>
            </div>
            <form class="admin-period" action="{{ route('get.home.index') }}" method="get" aria-label="Chọn kỳ báo cáo">
                <label for="report-month" class="visually-hidden">Tháng</label>
                <select class="form-select" id="report-month" name="month">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $month === $i ? 'selected' : '' }}>Tháng {{ $i }}</option>
                    @endfor
                </select>
                <label for="report-year" class="visually-hidden">Năm</label>
                <select class="form-select" id="report-year" name="year">
                    @for($i = now()->year; $i >= min(2024, $year); $i--)
                        <option value="{{ $i }}" {{ $year === $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-sliders" aria-hidden="true"></i> Áp dụng
                </button>
            </form>
        </div>
        <ul class="admin-metrics">
            @foreach($metrics as $metric)
                <li>
                    <a class="admin-metric" href="{{ route($metric['route']) }}">
                        <span class="admin-metric-icon admin-tone-{{ $metric['tone'] }}">
                            <i class="fa-solid {{ $metric['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <span class="admin-metric-content">
                            <span class="admin-metric-label">{{ $metric['label'] }}</span>
                            <strong>{{ number_format($metric['value'], 0, ',', '.') }} <small>{{ $metric['unit'] }}</small></strong>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel admin-chart-panel" aria-labelledby="admin-chart-title">
            <div class="admin-section-heading">
                <div>
                    <h2 id="admin-chart-title">Đăng ký người dùng</h2>
                    <p>Số tài khoản mới theo ngày trong kỳ {{ $period }}</p>
                </div>
                <span class="admin-chart-period"><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $period }}</span>
            </div>
            <div class="admin-chart">
                <canvas id="chartUser" role="img" aria-label="Biểu đồ đăng ký theo ngày, tổng cộng {{ $userCreateInDay ?? 0 }} người dùng mới trong kỳ {{ $period }}"></canvas>
            </div>
        </section>
        <section class="admin-panel admin-quick-panel" aria-labelledby="admin-quick-title">
            <div class="admin-section-heading">
                <h2 id="admin-quick-title">Thao tác nhanh</h2>
            </div>
            <ul class="admin-quick-list">
                @foreach($quickLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}">
                            <i class="fa-solid {{ $link['icon'] }}" aria-hidden="true"></i>
                            <span>{{ $link['label'] }}</span>
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection

@section('script')
    <script src="{{ asset('plugins/chart-js/chart.min.js') }}"></script>
    <script>
        const registrations = @json($dataChart['dataChartLineAccount']);
        new Chart(document.getElementById('chartUser'), {
            type: 'line',
            data: {
                labels: Object.keys(registrations),
                datasets: [{
                    label: 'Tài khoản mới',
                    data: Object.values(registrations),
                    borderColor: '#245f9a',
                    backgroundColor: 'rgba(39, 117, 184, 0.12)',
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    fill: true,
                    tension: 0.27,
                }],
            },
            options: {
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : undefined,
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: 4,
                        ticks: { precision: 0, maxTicksLimit: 6 },
                        grid: { color: '#e7edf4' },
                    },
                    x: {
                        grid: { display: false },
                        ticks: { maxRotation: 0, maxTicksLimit: 10 },
                    },
                },
            },
        });
    </script>
@endsection
