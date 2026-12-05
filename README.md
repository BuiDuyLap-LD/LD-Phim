# LD-Phim — Website Xem Phim Trực Tuyến

Dự án đồ án môn học xây dựng nền tảng xem phim trực tuyến **LD-Phim** sử dụng **Laravel**, **MySQL**, **Bootstrap 5**, và giao diện chuyển động tương tác (3D Fanned Arc Carousel, danh sách phim chuyển động dọc lấy cảm hứng từ D5 Render, xem nhanh short video 18s, hiệu ứng cuộn tải/mờ nội dung).

## Cấu trúc thư mục

- `BE/` — Mã nguồn ứng dụng Laravel (Controllers, Models, Views Blade, Migrations, Seeders, Public assets)
- `FE/` — Tài nguyên CSS/JS/hình ảnh giao diện
- `Database/movie_web.sql` — File SQL cơ sở dữ liệu mẫu
- `TaiLieuDacTa/` — Tài liệu đặc tả dự án
- `TaiLieuThietKeDatabase/` — Tài liệu thiết kế cơ sở dữ liệu
- `TaiLieuThietKeGiaoDien/` — Tài liệu thiết kế giao diện

## Hướng dẫn cài đặt & chạy dự án

1. Di chuyển vào thư mục `BE` và cài đặt các gói phụ thuộc:
   ```bash
   cd BE
   composer install
   ```
2. Tạo file cấu hình `.env` và sinh khóa ứng dụng:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Cấu hình kết nối MySQL trong `BE/.env` (`DB_DATABASE=movie_web`, `DB_USERNAME=root`, `DB_PASSWORD=`).
4. Tạo cơ sở dữ liệu `movie_web` trong MySQL, sau đó import `Database/movie_web.sql` **hoặc** chạy migration + dữ liệu mẫu:
   ```bash
   php artisan migrate --seed
   ```
5. Tạo symbolic link cho thư mục lưu trữ công khai:
   ```bash
   php artisan storage:link
   ```
6. Khởi chạy server phát triển:
   ```bash
   php artisan serve
   ```
   Mở trình duyệt tại `http://127.0.0.1:8000`.

## Tài khoản mẫu (khi chạy `DatabaseSeeder`)

- **Quản trị viên (Admin):** `admin@cinewave.vn` / `Admin@123`
- **Thành viên:** `minhanh@cinewave.vn` / `User@123`
