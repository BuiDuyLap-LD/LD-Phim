# Đặc tả cơ sở dữ liệu và lưu trữ dữ liệu

**Dự án:** Website xem phim trực tuyến  
**Mục đích:** Tài liệu ngắn làm cơ sở tạo ERD, migration và dữ liệu mẫu cho đồ án.

## 1. Nguyên tắc lưu trữ

- MySQL/MariaDB lưu dữ liệu nghiệp vụ và **đường dẫn** tới poster, trailer, video.
- Không lưu nguyên file ảnh/video trong MySQL dưới dạng BLOB.
- File poster/video được đặt trong thư mục lưu trữ của ứng dụng hoặc dùng URL video mẫu/nhúng hợp lệ. Với Laravel local, có thể lưu file trong `storage/app/public` và tạo liên kết công khai bằng `php artisan storage:link`.
- Lưu đường dẫn tương đối trong database, ví dụ `movies/posters/phim-mau.jpg`, thay vì đường dẫn máy tính như `C:\Users\...`.
- Chỉ dùng video mẫu, trailer hoặc nội dung được phép sử dụng. Không đưa phim có bản quyền lên hệ thống đồ án.

## 2. Các bảng

### `users` — tài khoản

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `id` | BIGINT UNSIGNED | Khóa chính, tự tăng |
| `name` | VARCHAR(100) | Bắt buộc |
| `email` | VARCHAR(150) | Bắt buộc, duy nhất |
| `password` | VARCHAR(255) | Mật khẩu đã băm, không lưu mật khẩu gốc |
| `role` | VARCHAR(20) | `admin` hoặc `user`, mặc định `user` |
| `is_active` | BOOLEAN/TINYINT | Mặc định `1`; `0` là tài khoản bị khóa |
| `created_at`, `updated_at` | TIMESTAMP | Thời điểm tạo/cập nhật |

### `categories` — thể loại

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `id` | BIGINT UNSIGNED | Khóa chính, tự tăng |
| `name` | VARCHAR(100) | Bắt buộc, duy nhất |
| `slug` | VARCHAR(120) | Bắt buộc, duy nhất; dùng trên URL |
| `created_at`, `updated_at` | TIMESTAMP | Thời điểm tạo/cập nhật |

### `movies` — phim

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `id` | BIGINT UNSIGNED | Khóa chính, tự tăng |
| `title` | VARCHAR(200) | Bắt buộc |
| `slug` | VARCHAR(220) | Bắt buộc, duy nhất |
| `description` | TEXT | Mô tả/tóm tắt, có thể để trống |
| `poster` | VARCHAR(255) | Đường dẫn poster; có thể để trống |
| `trailer_url` | VARCHAR(500) | URL trailer nếu có |
| `video_url` | VARCHAR(500) | URL hoặc đường dẫn video mẫu nếu có |
| `release_year` | SMALLINT UNSIGNED | Năm phát hành, có thể để trống |
| `duration` | SMALLINT UNSIGNED | Thời lượng tính bằng phút |
| `director` | VARCHAR(100) | Đạo diễn, có thể để trống |
| `actors` | TEXT | Danh sách diễn viên dạng văn bản cho phạm vi đồ án |
| `views` | INT UNSIGNED | Mặc định `0`; tăng khi mở trang xem theo quy tắc dự án |
| `is_featured` | BOOLEAN/TINYINT | Mặc định `0`; đánh dấu phim nổi bật |
| `created_at`, `updated_at` | TIMESTAMP | Thời điểm tạo/cập nhật |

`genre` không lưu trực tiếp trong `movies`: một phim có thể thuộc nhiều thể loại, nên dùng bảng nối `movie_category`.

### `movie_category` — liên kết phim và thể loại

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `movie_id` | BIGINT UNSIGNED | Khóa ngoại tới `movies.id` |
| `category_id` | BIGINT UNSIGNED | Khóa ngoại tới `categories.id` |

Dùng khóa chính ghép (`movie_id`, `category_id`) để không tạo liên kết trùng. Xóa phim thì xóa các liên kết của phim; xóa thể loại chỉ xóa liên kết, không xóa phim.

### `comments` — bình luận

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `id` | BIGINT UNSIGNED | Khóa chính, tự tăng |
| `user_id` | BIGINT UNSIGNED | Khóa ngoại tới `users.id` |
| `movie_id` | BIGINT UNSIGNED | Khóa ngoại tới `movies.id` |
| `content` | TEXT | Nội dung bình luận, bắt buộc |
| `created_at`, `updated_at` | TIMESTAMP | Thời điểm tạo/sửa |

Quyền sửa/xóa bình luận của thành viên được kiểm tra theo `user_id`; admin có quyền quản lý bình luận vi phạm.

### `favorites` — phim yêu thích

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `user_id` | BIGINT UNSIGNED | Khóa ngoại tới `users.id` |
| `movie_id` | BIGINT UNSIGNED | Khóa ngoại tới `movies.id` |
| `created_at` | TIMESTAMP | Thời điểm thêm yêu thích |

Dùng khóa chính ghép (`user_id`, `movie_id`) để mỗi thành viên chỉ lưu một phim một lần.

### `contacts` — liên hệ

| Cột | Kiểu gợi ý | Ràng buộc/ý nghĩa |
|---|---|---|
| `id` | BIGINT UNSIGNED | Khóa chính, tự tăng |
| `name` | VARCHAR(100) | Tên người gửi, bắt buộc |
| `email` | VARCHAR(150) | Email người gửi, bắt buộc |
| `subject` | VARCHAR(200) | Tiêu đề, tùy chọn |
| `message` | TEXT | Nội dung, bắt buộc |
| `is_read` | BOOLEAN/TINYINT | Mặc định `0`; admin đánh dấu đã đọc |
| `created_at` | TIMESTAMP | Thời điểm gửi |

Không cần `user_id` trong bảng này vì khách chưa đăng nhập cũng có thể gửi liên hệ.

## 3. Quan hệ

```text
users      1 ── N comments N ── 1 movies
users      N ── N movies       (qua favorites)
movies     N ── N categories   (qua movie_category)
contacts   lưu độc lập, không bắt buộc đăng nhập
```

Khóa ngoại đề xuất: `comments.user_id`, `comments.movie_id`, `favorites.user_id`, `favorites.movie_id`, `movie_category.movie_id`, `movie_category.category_id`. Xóa phim có thể xóa bình luận, yêu thích và liên kết thể loại liên quan theo quy tắc nghiệp vụ. Xóa tài khoản có thể xóa bình luận và yêu thích của tài khoản đó.

## 4. Quy ước lưu file

| Loại dữ liệu | Lưu ở đâu | Ví dụ giá trị trong database |
|---|---|---|
| Poster | `storage/app/public/movies/posters/` | `movies/posters/phim-mau.jpg` |
| Video mẫu local | `storage/app/public/movies/videos/` | `movies/videos/phim-mau.mp4` |
| Trailer ngoài | Nền tảng/nguồn được phép nhúng | URL trailer hợp lệ |
| Video ngoài | Nguồn video mẫu được phép sử dụng | URL video hợp lệ |

Cột `poster` và `video_url` chỉ chứa URL hoặc đường dẫn, không chứa dữ liệu nhị phân của file. Không lưu đường dẫn tuyệt đối gắn với máy cá nhân vì đường dẫn đó không dùng được khi chuyển máy hoặc triển khai nơi khác.

## 5. Phạm vi và tùy chọn

- Với bản đầu, mỗi phim có tối đa một `video_url`; chưa cần bảng tập phim.
- Nếu nhóm làm phim bộ, bổ sung bảng `episodes` gồm `id`, `movie_id`, `episode_number`, `title`, `video_url`, thời gian tạo/cập nhật; đặt duy nhất cặp (`movie_id`, `episode_number`).
- Chưa cần các bảng diễn viên riêng, đánh giá sao, thanh toán/VIP, phụ đề hoặc lịch sử xem vì không thuộc phạm vi hiện tại.
- Dùng charset/collation `utf8mb4` để lưu tiếng Việt có dấu. Tạo chỉ mục cho email, slug và các khóa ngoại thường dùng để tra cứu.

## 6. Dữ liệu mẫu đề xuất

- 1 tài khoản admin và 3–5 tài khoản thành viên.
- 6–8 thể loại.
- 10–15 phim với poster và video/trailer mẫu hợp lệ.
- 5–10 bình luận mẫu.
- Một số bản ghi liên hệ để trình bày trạng thái đã đọc/chưa đọc.

Dữ liệu mẫu nên được tạo bằng Laravel seeder để có thể dựng lại database nhanh trên máy khác.
