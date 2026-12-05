# Tài liệu đặc tả dự án: Website xem phim trực tuyến

Đồ án môn học · Bản nháp v0.1 · 01/12/2026

> Tài liệu này tổng hợp phân tích yêu cầu, thiết kế chức năng và cơ sở dữ liệu cho đồ án. Những mục đánh dấu **\[Cần bổ sung\]** là chỗ bạn tự điền hoặc điều chỉnh theo thực tế.

## 1. Giới thiệu

### 1.1. Mục tiêu

Xây dựng website cho phép người dùng tìm kiếm, xem thông tin và xem phim trực tuyến. Quản trị viên quản lý kho phim, thể loại, người dùng và các phản hồi từ người dùng.

### 1.2. Phạm vi

**Trong phạm vi:** quản lý phim và thể loại, xem phim, tài khoản người dùng, bình luận, phim yêu thích, liên hệ, trang quản trị.

**Ngoài phạm vi:** thanh toán và gói VIP, tải phim, phụ đề nhiều ngôn ngữ, gợi ý phim bằng AI, ứng dụng di động, hệ thống streaming tự xây dựng (dùng file video mẫu hoặc nhúng liên kết).

### 1.3. Lưu ý về nội dung phim

Đồ án chỉ phục vụ học tập. Nên dùng trailer, video mẫu hoặc nội dung được phép sử dụng, không đăng phim có bản quyền như một dịch vụ thật.

## 2. Công nghệ và môi trường

| Thành phần | Lựa chọn | Ghi chú |
| --- | --- | --- |
| Cơ sở dữ liệu | MySQL (XAMPP, thực chất là MariaDB 10.11) | Đã cài và truy cập được phpMyAdmin |
| Máy chủ web | Apache (XAMPP) | Cổng 80 |
| Ngôn ngữ | PHP | XAMPP hiện cài PHP 8.5.13; cần kiểm tra phiên bản Laravel chọn có hỗ trợ PHP này không |
| Framework | Laravel (đề xuất) | **\[Cần bổ sung\]** xác nhận framework cuối cùng |
| Giao diện | Blade + Bootstrap 5 | Responsive |
| Quản lý gói | Composer | Cài từ getcomposer.org |
| Quản lý mã nguồn | Git + GitHub | Nộp link GitHub khi hoàn thành |
| Vẽ sơ đồ | draw.io hoặc dbdiagram.io | Dùng cho use case và ERD |

**Thông tin kết nối CSDL (local):** host `127.0.0.1`, port `3306`, user `root`, mật khẩu để trống, tên database `movie_web`, collation `utf8mb4_unicode_ci`.

## 3. Đối tượng sử dụng (Actor)

| Actor | Mô tả |
| --- | --- |
| Khách | Người truy cập chưa đăng nhập |
| Thành viên | Người dùng đã đăng ký và đăng nhập, kế thừa quyền của Khách |
| Quản trị viên (Admin) | Người quản lý nội dung và người dùng của hệ thống |

## 4. Yêu cầu chức năng

### 4.1. Chức năng của Khách

| Mã | Chức năng | Mô tả |
| --- | --- | --- |
| KH01 | Xem trang chủ | Phim mới, phim nổi bật, phim theo thể loại |
| KH02 | Xem danh sách phim | Có phân trang |
| KH03 | Lọc phim theo thể loại | Chọn thể loại để xem các phim tương ứng |
| KH04 | Tìm kiếm phim | Tìm theo tên phim |
| KH05 | Xem chi tiết phim | Poster, mô tả, năm, thời lượng, thể loại, đạo diễn, diễn viên |
| KH06 | Đăng ký tài khoản | Nhập tên, email, mật khẩu |
| KH07 | Đăng nhập | Bằng email và mật khẩu |
| KH08 | Gửi liên hệ | Điền form, lưu vào CSDL |

### 4.2. Chức năng của Thành viên

| Mã | Chức năng | Mô tả |
| --- | --- | --- |
| TV01 | Xem phim | Phát video trong trang xem phim, tăng lượt xem |
| TV02 | Bình luận | Thêm, sửa, xóa bình luận của chính mình |
| TV03 | Phim yêu thích | Thêm hoặc bỏ phim khỏi danh sách yêu thích, xem danh sách |
| TV04 | Cập nhật thông tin cá nhân | Đổi tên, đổi mật khẩu |
| TV05 | Đăng xuất | Kết thúc phiên đăng nhập |

### 4.3. Chức năng của Quản trị viên

| Mã | Chức năng | Mô tả |
| --- | --- | --- |
| AD01 | Quản lý phim | Thêm, sửa, xóa, xem danh sách, tải poster |
| AD02 | Quản lý thể loại | Thêm, sửa, xóa |
| AD03 | Quản lý người dùng | Xem danh sách, khóa hoặc mở khóa, xóa tài khoản |
| AD04 | Quản lý bình luận | Xem và xóa bình luận vi phạm |
| AD05 | Quản lý liên hệ | Xem, đánh dấu đã đọc, xóa |
| AD06 | Thống kê cơ bản (tùy chọn) | Tổng số phim, người dùng, lượt xem |

AD01 và AD02 là phần đáp ứng yêu cầu **thêm, sửa, xóa** của môn học.

## 5. Yêu cầu phi chức năng

| Nhóm | Yêu cầu |
| --- | --- |
| Giao diện | Rõ ràng, dễ dùng, hiển thị tốt trên máy tính và điện thoại |
| Bảo mật | Mật khẩu mã hóa (bcrypt), phân quyền khu vực admin, chống SQL Injection và CSRF (Laravel hỗ trợ sẵn), kiểm tra dữ liệu đầu vào |
| Hiệu năng | Danh sách phim có phân trang, trang tải trong thời gian hợp lý |
| Toàn vẹn dữ liệu | Dùng khóa ngoại, xử lý dữ liệu liên quan khi xóa phim hoặc người dùng |
| Tiếng Việt | Giao diện và CSDL hỗ trợ đầy đủ chữ có dấu (utf8mb4) |
| Bảo trì | Mô hình MVC, có migration và seeder để dựng lại CSDL nhanh |

## 6. Quy tắc nghiệp vụ

1. Email đăng ký phải là duy nhất.
2. Một thành viên chỉ được sửa hoặc xóa bình luận của chính mình.
3. Một phim có thể thuộc nhiều thể loại.
4. Một thành viên chỉ thêm một phim vào yêu thích một lần.
5. Tài khoản bị khóa không đăng nhập được.
6. Chỉ quản trị viên truy cập được khu vực `/admin`.
7. Mỗi lượt mở trang xem phim làm tăng lượt xem của phim thêm 1.
8. Khi xóa phim, các bình luận, yêu thích và tập phim liên quan bị xóa theo.

## 7. Danh sách use case

| Actor | Use case |
| --- | --- |
| Khách | Xem trang chủ, Xem danh sách phim, Lọc theo thể loại, Tìm kiếm phim, Xem chi tiết phim, Đăng ký, Đăng nhập, Gửi liên hệ |
| Thành viên | Xem phim, Bình luận, Quản lý phim yêu thích, Cập nhật thông tin cá nhân, Đăng xuất |
| Quản trị viên | Quản lý phim, Quản lý thể loại, Quản lý người dùng, Quản lý bình luận, Quản lý liên hệ |

Trong sơ đồ use case, Thành viên **kế thừa** Khách. Các use case Bình luận, Quản lý phim yêu thích, Cập nhật thông tin cá nhân có quan hệ `<<include>>` với Đăng nhập.

### 7.1. Đặc tả use case mẫu

**UC-01: Đăng nhập**

| Mục | Nội dung |
| --- | --- |
| Actor | Khách, Quản trị viên |
| Tiền điều kiện | Đã có tài khoản và chưa đăng nhập |
| Luồng chính | 1. Người dùng mở trang đăng nhập. 2. Nhập email và mật khẩu. 3. Hệ thống kiểm tra thông tin. 4. Đăng nhập thành công, chuyển về trang chủ (admin chuyển về trang quản trị). |
| Luồng thay thế | Sai email hoặc mật khẩu: hiển thị thông báo lỗi. Tài khoản bị khóa: hiển thị thông báo tài khoản đã bị khóa. |
| Hậu điều kiện | Phiên đăng nhập được tạo |

**UC-02: Xem phim**

| Mục | Nội dung |
| --- | --- |
| Actor | Thành viên |
| Tiền điều kiện | Đã đăng nhập, phim tồn tại |
| Luồng chính | 1. Chọn phim từ danh sách hoặc kết quả tìm kiếm. 2. Xem trang chi tiết. 3. Bấm Xem phim. 4. Hệ thống phát video và tăng lượt xem thêm 1. |
| Luồng thay thế | Chưa đăng nhập: chuyển tới trang đăng nhập. Phim chưa có video: hiển thị thông báo. |
| Hậu điều kiện | Lượt xem của phim tăng thêm 1 |

**UC-03: Thêm phim**

| Mục | Nội dung |
| --- | --- |
| Actor | Quản trị viên |
| Tiền điều kiện | Đã đăng nhập với quyền admin |
| Luồng chính | 1. Vào Quản lý phim và bấm Thêm mới. 2. Nhập tiêu đề, mô tả, năm, thời lượng, đạo diễn, diễn viên, thể loại, poster, liên kết video. 3. Bấm Lưu. 4. Hệ thống kiểm tra dữ liệu, lưu phim và quay về danh sách. |
| Luồng thay thế | Thiếu trường bắt buộc hoặc poster sai định dạng: hiển thị lỗi, giữ lại dữ liệu đã nhập. |
| Hậu điều kiện | Phim mới xuất hiện trong danh sách và trên trang người dùng |

**\[Cần bổ sung\]** đặc tả các use case còn lại theo mẫu trên (Đăng ký, Bình luận, Sửa phim, Xóa phim...).

## 8. Thiết kế cơ sở dữ liệu

Tên database: `movie_web`. Gồm 8 bảng (bảng `episodes` là tùy chọn).

### 8.1. Bảng `users`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã người dùng |
| name | VARCHAR(100) | NOT NULL | Họ tên |
| email | VARCHAR(150) | NOT NULL, UNIQUE | Email đăng nhập |
| password | VARCHAR(255) | NOT NULL | Mật khẩu đã mã hóa |
| role | ENUM('admin','user') | NOT NULL, mặc định 'user' | Vai trò |
| is\_active | TINYINT(1) | NOT NULL, mặc định 1 | 1 hoạt động, 0 bị khóa |
| created\_at, updated\_at | TIMESTAMP | NULL | Thời gian tạo và cập nhật |

### 8.2. Bảng `categories`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã thể loại |
| name | VARCHAR(100) | NOT NULL, UNIQUE | Tên thể loại |
| slug | VARCHAR(120) | NOT NULL, UNIQUE | Đường dẫn thân thiện |
| created\_at, updated\_at | TIMESTAMP | NULL |  |

### 8.3. Bảng `movies`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã phim |
| title | VARCHAR(200) | NOT NULL | Tên phim |
| slug | VARCHAR(220) | NOT NULL, UNIQUE | Đường dẫn thân thiện |
| description | TEXT | NULL | Nội dung tóm tắt |
| poster | VARCHAR(255) | NULL | Đường dẫn ảnh poster |
| trailer\_url | VARCHAR(255) | NULL | Liên kết trailer |
| video\_url | VARCHAR(255) | NULL | Liên kết hoặc đường dẫn video |
| release\_year | SMALLINT UNSIGNED | NULL | Năm phát hành |
| duration | SMALLINT UNSIGNED | NULL | Thời lượng (phút) |
| director | VARCHAR(100) | NULL | Đạo diễn |
| actors | TEXT | NULL | Danh sách diễn viên |
| views | INT UNSIGNED | NOT NULL, mặc định 0 | Lượt xem |
| is\_featured | TINYINT(1) | NOT NULL, mặc định 0 | Phim nổi bật |
| created\_at, updated\_at | TIMESTAMP | NULL |  |

### 8.4. Bảng `movie_category` (bảng trung gian)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| movie\_id | BIGINT UNSIGNED | FK → movies.id, ON DELETE CASCADE | Mã phim |
| category\_id | BIGINT UNSIGNED | FK → categories.id, ON DELETE CASCADE | Mã thể loại |

Khóa chính ghép: (movie\_id, category\_id).

### 8.5. Bảng `episodes` (tùy chọn, dùng cho phim bộ)

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã tập |
| movie\_id | BIGINT UNSIGNED | FK → movies.id, ON DELETE CASCADE | Phim chứa tập |
| episode\_number | SMALLINT UNSIGNED | NOT NULL | Số tập |
| title | VARCHAR(200) | NULL | Tên tập |
| video\_url | VARCHAR(255) | NOT NULL | Liên kết video |
| created\_at, updated\_at | TIMESTAMP | NULL |  |

Ràng buộc duy nhất: (movie\_id, episode\_number).

### 8.6. Bảng `comments`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã bình luận |
| user\_id | BIGINT UNSIGNED | FK → users.id, ON DELETE CASCADE | Người bình luận |
| movie\_id | BIGINT UNSIGNED | FK → movies.id, ON DELETE CASCADE | Phim được bình luận |
| content | TEXT | NOT NULL | Nội dung |
| created\_at, updated\_at | TIMESTAMP | NULL |  |

### 8.7. Bảng `favorites`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| user\_id | BIGINT UNSIGNED | FK → users.id, ON DELETE CASCADE | Người dùng |
| movie\_id | BIGINT UNSIGNED | FK → movies.id, ON DELETE CASCADE | Phim yêu thích |
| created\_at | TIMESTAMP | NULL | Thời điểm thêm |

Khóa chính ghép: (user\_id, movie\_id), đảm bảo mỗi phim chỉ được thêm một lần.

### 8.8. Bảng `contacts`

| Cột | Kiểu dữ liệu | Ràng buộc | Mô tả |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED | PK, AUTO\_INCREMENT | Mã liên hệ |
| name | VARCHAR(100) | NOT NULL | Tên người gửi |
| email | VARCHAR(150) | NOT NULL | Email người gửi |
| subject | VARCHAR(200) | NULL | Tiêu đề |
| message | TEXT | NOT NULL | Nội dung |
| is\_read | TINYINT(1) | NOT NULL, mặc định 0 | Đã đọc hay chưa |
| created\_at | TIMESTAMP | NULL | Thời điểm gửi |

### 8.9. Quan hệ giữa các bảng

| Quan hệ | Kiểu | Thực hiện qua |
| --- | --- | --- |
| users – comments | 1 – N | comments.user\_id |
| movies – comments | 1 – N | comments.movie\_id |
| movies – episodes | 1 – N | episodes.movie\_id |
| movies – categories | N – N | movie\_category |
| users – movies (yêu thích) | N – N | favorites |

**\[Cần bổ sung\]** sơ đồ ERD vẽ bằng dbdiagram.io hoặc MySQL Workbench dựa trên các bảng trên.

## 9. Danh sách trang và đường dẫn

### 9.1. Trang công khai

| Đường dẫn | Trang | Chức năng |
| --- | --- | --- |
| `/` | Trang chủ | KH01 |
| `/movies` | Danh sách phim | KH02 |
| `/categories/{slug}` | Phim theo thể loại | KH03 |
| `/search?q=` | Kết quả tìm kiếm | KH04 |
| `/movies/{slug}` | Chi tiết phim | KH05 |
| `/register` | Đăng ký | KH06 |
| `/login` | Đăng nhập | KH07 |
| `/contact` | Liên hệ | KH08 |

### 9.2. Trang dành cho thành viên

| Đường dẫn | Trang | Chức năng |
| --- | --- | --- |
| `/watch/{slug}` | Xem phim | TV01 |
| `/movies/{id}/comments` (POST) | Gửi bình luận | TV02 |
| `/comments/{id}` (PUT, DELETE) | Sửa, xóa bình luận | TV02 |
| `/favorites` | Danh sách yêu thích | TV03 |
| `/favorites/{movie}` (POST, DELETE) | Thêm, bỏ yêu thích | TV03 |
| `/profile` | Thông tin cá nhân | TV04 |
| `/logout` (POST) | Đăng xuất | TV05 |

### 9.3. Trang quản trị

| Đường dẫn | Trang | Chức năng |
| --- | --- | --- |
| `/admin` | Bảng điều khiển, thống kê | AD06 |
| `/admin/movies` | Danh sách, thêm, sửa, xóa phim | AD01 |
| `/admin/categories` | Danh sách, thêm, sửa, xóa thể loại | AD02 |
| `/admin/users` | Quản lý người dùng | AD03 |
| `/admin/comments` | Quản lý bình luận | AD04 |
| `/admin/contacts` | Quản lý liên hệ | AD05 |

## 10. Cấu trúc dự án Laravel (dự kiến)

| Thành phần | Nội dung |
| --- | --- |
| Model | User, Category, Movie, Episode, Comment, Contact (yêu thích dùng quan hệ belongsToMany giữa User và Movie) |
| Controller (người dùng) | HomeController, MovieController, WatchController, CommentController, FavoriteController, ContactController, ProfileController, AuthController |
| Controller (admin) | Admin\\DashboardController, Admin\\MovieController, Admin\\CategoryController, Admin\\UserController, Admin\\CommentController, Admin\\ContactController |
| Middleware | `auth` (đã đăng nhập), `admin` (kiểm tra role = admin, tự viết), kiểm tra tài khoản bị khóa |
| Migration | Một file cho mỗi bảng ở mục 8, chạy bằng `php artisan migrate` |
| Seeder | Tài khoản admin mẫu, thể loại mẫu, vài phim mẫu |
| View (Blade) | `layouts/app`, `layouts/admin`, `home`, `movies/index`, `movies/show`, `watch`, `contact`, `auth/*`, `admin/*` |
| Validation | Dùng Form Request cho phim, thể loại, bình luận, liên hệ, đăng ký |
| Lưu file | Poster lưu trong `storage/app/public`, chạy `php artisan storage:link` |

## 11. Dữ liệu mẫu

| Dữ liệu | Số lượng gợi ý |
| --- | --- |
| Tài khoản admin | 1 |
| Tài khoản thành viên | 3 đến 5 |
| Thể loại | 6 đến 8 (Hành động, Tình cảm, Hài, Kinh dị, Hoạt hình, Khoa học viễn tưởng...) |
| Phim | 10 đến 15, có poster và liên kết video hoặc trailer hợp lệ |
| Bình luận | 5 đến 10 |

## 12. Kế hoạch thực hiện

- [x] Cài XAMPP, truy cập được phpMyAdmin
- [ ] Chốt use case và vẽ sơ đồ use case
- [ ] Vẽ ERD và hoàn thiện bảng mô tả CSDL
- [ ] Nộp phần phân tích thiết kế lên Google Drive
- [ ] Cài Composer, tạo dự án Laravel, kết nối CSDL
- [ ] Viết migration và seeder
- [ ] Làm đăng ký, đăng nhập, phân quyền admin
- [ ] Làm CRUD phim và thể loại (trang admin)
- [ ] Làm giao diện người dùng: trang chủ, danh sách, chi tiết, xem phim
- [ ] Làm bình luận, yêu thích, liên hệ
- [ ] Làm quản lý người dùng, bình luận, liên hệ (admin)
- [ ] Kiểm thử, chụp ảnh giao diện, đẩy code lên GitHub, nộp link

## 13. Kiểm thử cơ bản

| Mã | Kịch bản | Kết quả mong đợi |
| --- | --- | --- |
| TC01 | Đăng ký với email đã tồn tại | Báo lỗi email trùng |
| TC02 | Đăng nhập sai mật khẩu | Báo lỗi, không đăng nhập |
| TC03 | Đăng nhập bằng tài khoản bị khóa | Báo tài khoản bị khóa |
| TC04 | Thành viên truy cập `/admin` | Bị từ chối (403 hoặc chuyển hướng) |
| TC05 | Admin thêm phim đủ thông tin | Phim xuất hiện trong danh sách |
| TC06 | Admin thêm phim thiếu tên | Báo lỗi, giữ lại dữ liệu đã nhập |
| TC07 | Admin xóa phim | Phim, bình luận, yêu thích liên quan bị xóa |
| TC08 | Tìm kiếm tên phim không tồn tại | Hiển thị thông báo không có kết quả |
| TC09 | Mở trang xem phim | Lượt xem tăng thêm 1 |
| TC10 | Thành viên sửa bình luận của người khác | Bị từ chối |
| TC11 | Thêm cùng một phim vào yêu thích hai lần | Chỉ lưu một bản ghi |

## 14. Đối chiếu với yêu cầu môn học

| Yêu cầu môn học | Nội dung đáp ứng |
| --- | --- |
| Phân tích yêu cầu website | Mục 1 đến 6 |
| Thiết kế use case | Mục 7 (cần vẽ sơ đồ) |
| CSDL tối thiểu 3 bảng, thiết kế chi tiết | Mục 8 (8 bảng) |
| Chức năng thêm, sửa, xóa | AD01, AD02 và các chức năng bình luận, yêu thích |
| Kết nối cơ sở dữ liệu MySQL | Mục 2 |
| Có các trang trang chủ, liên hệ... | Mục 9 |
| Dùng framework | Laravel |
| Nộp GitHub hoặc Word kèm ảnh, và Google Drive cho phần thiết kế | Mục 12 |

## 15. Các điểm cần quyết định và bổ sung

- [ ] Khách có được xem phim không, hay bắt buộc đăng nhập?
- [ ] Có làm phim bộ (bảng `episodes`) không, hay mỗi phim chỉ một video?
- [ ] Có thêm đánh giá bằng sao cho phim không?
- [ ] Video dùng file tự upload hay nhúng liên kết (YouTube)?
- [ ] Có làm trang thống kê cho admin không?
- [ ] Xác nhận framework và phiên bản PHP tương thích
- [ ] Thông tin nhóm, họ tên sinh viên, tên giảng viên, tên môn học (để điền trang bìa báo cáo)
