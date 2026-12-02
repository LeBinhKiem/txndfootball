<?php

return [
    'Vận hành' => [
        ['key' => 'home', 'label' => 'Tổng quan', 'icon' => 'fa-chart-pie'],
        ['key' => 'info', 'label' => 'Thông tin CLB', 'icon' => 'fa-shield-halved', 'description' => 'Cập nhật giới thiệu, lịch sử và thông tin liên hệ của câu lạc bộ.'],
    ],
    'Đội bóng & truyền thông' => [
        ['key' => 'players', 'label' => 'Cầu thủ', 'icon' => 'fa-people-group', 'subject' => 'cầu thủ', 'description' => 'Quản lý hồ sơ cầu thủ đội một và đội trẻ.'],
        ['key' => 'coaches', 'label' => 'Ban huấn luyện', 'icon' => 'fa-clipboard-user', 'subject' => 'huấn luyện viên', 'description' => 'Cập nhật thông tin các thành viên trong ban huấn luyện.'],
        ['key' => 'blog', 'label' => 'Bài viết', 'icon' => 'fa-newspaper', 'subject' => 'bài viết', 'description' => 'Quản lý tin tức và bài viết trên website câu lạc bộ.'],
        ['key' => 'blog_categories', 'label' => 'Chuyên mục bài viết', 'icon' => 'fa-folder-tree', 'subject' => 'chuyên mục', 'description' => 'Sắp xếp bài viết theo chuyên mục.'],
        ['key' => 'medias', 'label' => 'Thư viện media', 'icon' => 'fa-photo-film', 'subject' => 'video', 'description' => 'Quản lý video xuất hiện trên website câu lạc bộ.'],
        ['key' => 'banners', 'label' => 'Banner trang chủ', 'icon' => 'fa-images', 'subject' => 'banner', 'description' => 'Quản lý ảnh, thứ tự và trạng thái hiển thị của banner trên trang chủ.'],
    ],
    'Cửa hàng' => [
        ['key' => 'orders', 'label' => 'Đơn hàng', 'icon' => 'fa-bag-shopping', 'description' => 'Theo dõi đơn hàng, phương thức thanh toán và trạng thái xử lý.'],
        ['key' => 'products', 'label' => 'Sản phẩm', 'icon' => 'fa-shirt', 'subject' => 'sản phẩm', 'description' => 'Quản lý giá, số lượng và trạng thái hiển thị của sản phẩm.'],
        ['key' => 'categories', 'label' => 'Danh mục sản phẩm', 'icon' => 'fa-tags', 'subject' => 'danh mục sản phẩm', 'description' => 'Sắp xếp sản phẩm theo danh mục của cửa hàng.'],
    ],
    'Tài khoản' => [
        ['key' => 'user', 'label' => 'Người dùng', 'icon' => 'fa-users', 'description' => 'Quản lý tài khoản và trạng thái truy cập của người dùng.'],
        ['key' => 'admin', 'label' => 'Quản trị viên', 'icon' => 'fa-user-shield', 'subject' => 'quản trị viên', 'description' => 'Quản lý tài khoản có quyền truy cập khu vực Admin.'],
    ],
];
