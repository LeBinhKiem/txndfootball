# TXND Football

## Cài đặt cục bộ

1. Cài các gói PHP bằng `composer install`.
2. Sao chép `.env.example` thành `.env`, tạo một cơ sở dữ liệu MySQL trống và điền thông tin kết nối vào `.env`.
3. Tạo khóa ứng dụng, chạy migration và tạo liên kết lưu trữ.

   ```sh
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   ```

4. Chạy `php artisan serve` để mở trang tại `http://127.0.0.1:8000`. Khi chạy bằng XAMPP, trỏ máy chủ web vào thư mục `public` và đặt `APP_URL` theo địa chỉ cục bộ.

