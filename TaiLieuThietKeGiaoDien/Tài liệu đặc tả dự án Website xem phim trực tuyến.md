# Prompt thiết kế giao diện — Website xem phim trực tuyến

## Định hướng thiết kế đề xuất

Xây dựng giao diện theo phong cách **cinema dark editorial**: nền xanh đen/than chì tạo cảm giác phòng chiếu, chữ sáng có tương phản cao, màu vàng hổ phách hoặc đỏ san hô dùng tiết chế cho nút hành động và trạng thái nổi bật. Dùng poster phim làm điểm nhấn, bố cục giàu hình ảnh nhưng rõ ràng, ưu tiên tìm phim và đi tới trang xem nhanh. Có thể tạo cảm giác kể chuyện điện ảnh bằng ảnh lớn, chuyển động nhẹ và chuyển cảnh mượt; tránh biến website thành landing page cuộn dài vì đây là hệ thống có nhiều trang và chức năng thực tế.

Prompt dưới đây giữ cách mô tả cụ thể, phân khu, thành phần, trạng thái và responsive của prompt Tidewell; toàn bộ tên gọi, nội dung và luồng được thay bằng yêu cầu trong tài liệu đặc tả đồ án.

---

## PROMPT HOÀN CHỈNH

Thiết kế giao diện và trải nghiệm cho **website xem phim trực tuyến phục vụ đồ án môn học**, bằng tiếng Việt, tên tạm thời là **CineWave** (có thể đổi tên). Giao diện phải bám sát phạm vi và chức năng trong đặc tả: khách xem/tìm/lọc phim, xem chi tiết, đăng ký/đăng nhập, gửi liên hệ; thành viên xem phim, bình luận, quản lý yêu thích, cập nhật thông tin; quản trị viên quản lý phim, thể loại, người dùng, bình luận và liên hệ. Ưu tiên giao diện khả thi để triển khai bằng **Laravel Blade + Bootstrap 5**, dữ liệu MySQL, hiển thị tốt trên máy tính và điện thoại.

Đây là website nhiều trang có điều hướng nhất quán, không phải trang giới thiệu sản phẩm một trang. Có thể dùng micro-interaction và chuyển động tinh tế để tạo không khí điện ảnh, nhưng nội dung, điều khiển và khả năng đọc luôn rõ ràng. Không tự thêm thanh toán, gói VIP, tải phim, phụ đề đa ngôn ngữ, gợi ý AI, ứng dụng di động, đánh giá sao hoặc hệ thống streaming riêng. Video chỉ dùng file mẫu hoặc liên kết nhúng hợp lệ; nội dung mẫu cần là trailer/video được phép sử dụng.

### 1. Phong cách hình ảnh và quy tắc giao diện

- Tạo ngôn ngữ hình ảnh hiện đại, điện ảnh, gọn và dễ sử dụng; phù hợp đồ án sinh viên có thể hiện thực bằng HTML/CSS/Bootstrap.
- Giao diện người xem dùng nền xanh đen hoặc than chì, bề mặt thẻ tối hơn/sáng hơn nền một mức, chữ trắng ngà, chữ phụ xám xanh. Chọn một màu nhấn duy nhất như vàng hổ phách hoặc đỏ san hô cho nút chính, liên kết đang chọn, nhãn “Nổi bật” và trạng thái tương tác. Duy trì tương phản đủ đọc; không lạm dụng gradient, glow hoặc hiệu ứng kính.
- Dùng font sans-serif dễ đọc, hỗ trợ đầy đủ tiếng Việt có dấu. Tiêu đề phim có phân cấp rõ; nội dung mô tả và metadata nhỏ hơn nhưng vẫn dễ đọc.
- Poster dùng khung dọc thống nhất theo tỷ lệ gần 2:3, ảnh cover của phim nổi bật có thể dùng tỷ lệ ngang rộng. Ảnh mẫu cần mang tính minh họa, không dùng nhận diện thương hiệu nền tảng phim thật hay nội dung có bản quyền trái phép.
- Thẻ phim có poster, tên phim, năm phát hành và thông tin thể loại hoặc thời lượng khi có. Hover/focus có thể hiện nút xem chi tiết/yêu thích; trên cảm ứng, các hành động phải luôn dễ tìm mà không phụ thuộc hover.
- Có trạng thái rõ ràng cho loading, không có kết quả, lỗi tải nội dung, form sai dữ liệu, chưa đăng nhập, tài khoản bị khóa và video chưa có. Dùng thông báo ngắn tiếng Việt, đặt gần vùng liên quan.
- Dùng icon nhất quán, nét đơn giản; mọi nút chỉ có icon cần có nhãn truy cập hoặc tooltip. Thiết kế trạng thái focus bàn phím, vùng bấm đủ lớn, nhãn form và thông báo lỗi dễ nhận biết.

### 2. Điều hướng và khung dùng chung

**Header người xem:** logo CineWave ở trái; các mục “Trang chủ”, “Phim”, menu/chọn “Thể loại”, “Liên hệ”; ô tìm kiếm phim theo tên; khu vực “Đăng nhập/Đăng ký” khi khách chưa đăng nhập. Khi thành viên đăng nhập, thay bằng avatar/tên tài khoản và menu gồm “Phim yêu thích”, “Thông tin cá nhân”, “Đăng xuất”. Có thể đặt biểu tượng trái tim cạnh mục yêu thích. Header gọn, cố định hoặc sticky nếu phù hợp; không che nội dung khi cuộn.

**Footer:** tên website, mô tả ngắn đây là đồ án học tập, liên kết đến Trang chủ, Phim, Liên hệ, cùng thông tin liên hệ mẫu. Không trình bày nội dung như dịch vụ thương mại hoặc cam kết bản quyền không có trong đặc tả.

**Điều hướng admin:** giao diện riêng, ưu tiên tính dễ quản lý; sidebar có “Tổng quan”, “Phim”, “Thể loại”, “Người dùng”, “Bình luận”, “Liên hệ”. Có tiêu đề trang, breadcrumb, tài khoản admin và nút đăng xuất. Trên màn nhỏ sidebar thu gọn thành menu.

### 3. Các trang người xem

#### Trang chủ `/`

1. Header dùng chung.
2. Khu vực phim nổi bật dạng hero ngang rộng, dùng ảnh nền/ảnh cover có lớp phủ để chữ dễ đọc. Hiển thị tiêu đề, năm phát hành, thời lượng, thể loại, mô tả rút gọn và nút **Xem chi tiết**. Có nút **Xem phim** nếu có video và quyền xem phù hợp với quy tắc đăng nhập của đặc tả; nếu khách chưa thể xem, yêu cầu đăng nhập bằng thông báo rõ ràng.
3. Các hàng hoặc lưới phim: **Phim nổi bật**, **Phim mới**, và phim theo một số thể loại. Dữ liệu phải xuất phát từ phim và thể loại trong hệ thống; không tạo bảng xếp hạng hay điểm đánh giá không có trong đặc tả.
4. Nút “Xem tất cả” dẫn đến `/movies` hoặc trang thể loại tương ứng.
5. Nếu chưa có dữ liệu, thay các hàng phim bằng empty state thân thiện và gợi ý quay lại sau.

#### Danh sách phim `/movies`

- Tiêu đề trang “Tất cả phim”, mô tả ngắn, lưới poster nhất quán và phân trang dễ thấy.
- Có chọn/lọc thể loại dẫn tới `/categories/{slug}`; cho phép tìm theo tên qua ô tìm kiếm và `/search?q=`.
- Có thể dùng bộ lọc/sắp xếp đơn giản chỉ khi dựa trên dữ liệu sẵn có, ví dụ năm phát hành hoặc phim mới; không thêm bộ lọc điểm sao, quốc gia hay độ tuổi vì chưa được mô tả trong đặc tả.
- Giữ lựa chọn lọc/từ khóa khi chuyển trang nếu khả thi. Trạng thái không có kết quả hiển thị từ khóa đã tìm và nút xóa tìm kiếm.

#### Trang thể loại `/categories/{slug}` và kết quả tìm kiếm `/search?q=`

- Tái sử dụng lưới phim, header, phân trang và card của trang danh sách.
- Hiển thị rõ tên thể loại hoặc nội dung tìm kiếm; có nút quay lại danh sách phim/xóa từ khóa.
- Trường hợp thể loại không tồn tại hoặc tìm kiếm không có phim cần có empty state, không để trang trống.

#### Chi tiết phim `/movies/{slug}`

- Hero gồm poster, ảnh nền rộng nếu có, tiêu đề, năm, thời lượng, thể loại dạng chip, đạo diễn, diễn viên, mô tả.
- Nút chính **Xem phim** dẫn đến `/watch/{slug}`; nếu chưa đăng nhập thì thể hiện quy tắc yêu cầu đăng nhập theo đặc tả, không để người dùng bấm rồi gặp lỗi bất ngờ.
- Có trailer nếu `trailer_url` tồn tại; nếu không có thì ẩn vùng trailer, không để khung trống.
- Thành viên có nút thêm/bỏ **Yêu thích** với trạng thái đã chọn rõ ràng; khách được yêu cầu đăng nhập khi chọn.
- Khu vực bình luận phía dưới: danh sách nội dung, tên thành viên, thời gian; thành viên có form bình luận và chỉ thấy tùy chọn sửa/xóa trên bình luận của chính mình. Khách thấy lời mời đăng nhập để bình luận. Không có chấm sao hoặc điểm đánh giá.
- Nếu không có bình luận, trình bày lời mời bình luận đầu tiên phù hợp quyền người dùng.

#### Trang xem phim `/watch/{slug}`

- Bố cục ưu tiên trình phát video lớn, nền tối, ít thành phần gây xao nhãng. Có breadcrumb/nút quay về chi tiết phim, tiêu đề phim và thông tin cơ bản.
- Phát `video_url` hoặc tập phim nếu đồ án chọn triển khai bảng `episodes`; phần tập phim là tùy chọn, chỉ thiết kế khi có dữ liệu. Không giả định có playlist, phụ đề nhiều ngôn ngữ, tải xuống, chất lượng phát trực tuyến hoặc quảng cáo.
- Nếu phim chưa có video, thay trình phát bằng thông báo “Phim hiện chưa có video” và nút quay lại chi tiết. Nếu cần đăng nhập mới xem, hiển thị thông báo và nút đăng nhập.
- Khi mở trang xem, lượt xem tăng theo quy tắc nghiệp vụ. Không cần hiển thị số liệu lượt xem nổi bật nếu không phục vụ trải nghiệm.

#### Đăng nhập `/login` và đăng ký `/register`

- Trang form gọn, đồng bộ nền tối nhưng có bề mặt form sáng/tối đủ tương phản, logo, tiêu đề, mô tả ngắn và liên kết chuyển qua lại giữa đăng nhập/đăng ký.
- Đăng nhập: email, mật khẩu, nút hiện/ẩn mật khẩu tùy chọn, nút “Đăng nhập”. Đăng ký: họ tên, email, mật khẩu, xác nhận mật khẩu nếu triển khai. Ghi chú email phải duy nhất.
- Thiết kế các trạng thái lỗi: thiếu/sai dữ liệu, email đã được dùng, sai email/mật khẩu, tài khoản bị khóa. Giữ dữ liệu hợp lệ sau lỗi và không hiển thị mật khẩu.
- Sau đăng nhập, thành viên trở về trang phù hợp; admin tới bảng điều khiển quản trị.

#### Phim yêu thích `/favorites`

- Chỉ thành viên truy cập. Hiển thị tiêu đề “Phim yêu thích”, số lượng nếu có, lưới card phim và nút bỏ yêu thích.
- Empty state giải thích danh sách đang trống và nút khám phá phim. Khách chưa đăng nhập được đưa tới đăng nhập.

#### Hồ sơ `/profile`

- Chỉ thành viên truy cập. Form cập nhật tên và đổi mật khẩu; tách rõ thông tin hiện tại và thao tác lưu.
- Có phản hồi cập nhật thành công và lỗi xác thực/kiểm tra đầu vào. Không thêm các trường hồ sơ hoặc cài đặt chưa có trong đặc tả.

#### Liên hệ `/contact`

- Tiêu đề và đoạn giới thiệu ngắn. Form gồm tên, email, tiêu đề tùy chọn, nội dung; nút gửi và thông báo thành công/lỗi.
- Khách có thể gửi liên hệ. Nêu ngắn gọn rằng thông tin được gửi tới đội ngũ quản trị để tiếp nhận; không giả lập live chat hoặc hệ thống hỗ trợ trực tiếp.

### 4. Khu vực quản trị

Thiết kế các trang admin theo cùng một hệ thống quản trị: nền trung tính sáng hoặc tối dịu, sidebar rõ ràng, bảng dễ quét, nút hành động phân biệt, form có nhãn và lỗi validation. Có xác nhận trước thao tác xóa; thao tác khóa/mở khóa có trạng thái và thông báo kết quả. Admin không dùng bố cục poster dày đặc của giao diện người xem.

#### Tổng quan `/admin`

- Các thẻ thống kê cơ bản nếu triển khai AD06: tổng số phim, người dùng, lượt xem. Đây chỉ là số liệu tổng quan, không tự tạo biểu đồ phân tích phức tạp.
- Khu vực lối tắt quản lý phim, thể loại, người dùng, bình luận, liên hệ. Nếu thống kê tùy chọn chưa được làm, giữ trang tổng quan đơn giản với các lối tắt.

#### Quản lý phim `/admin/movies`

- Bảng danh sách có poster thumbnail, tên phim, năm, thể loại, trạng thái nổi bật và nút xem/sửa/xóa; tìm kiếm/phân trang nếu phù hợp.
- Nút **Thêm phim** mở trang/form riêng hoặc modal rộng, gồm tên, slug nếu cần, mô tả, năm, thời lượng, đạo diễn, diễn viên, thể loại nhiều lựa chọn, poster, trailer URL, video URL, trạng thái phim nổi bật.
- Thể hiện xem trước poster và lỗi định dạng/tải ảnh. Có trạng thái thiếu trường bắt buộc và giữ nội dung đã nhập sau lỗi.
- Xóa phim dùng hộp xác nhận, nêu rõ bình luận, yêu thích và tập phim liên quan sẽ bị xóa theo quy tắc dữ liệu.

#### Quản lý thể loại `/admin/categories`

- Bảng thể loại gồm tên, slug, số phim nếu có thể tính từ quan hệ, hành động thêm/sửa/xóa.
- Form thêm/sửa gọn; hiển thị lỗi tên hoặc slug bị trùng. Xóa cần xác nhận và xử lý quan hệ phim rõ ràng.

#### Quản lý người dùng `/admin/users`

- Bảng gồm tên, email, vai trò, trạng thái hoạt động và ngày tạo nếu có.
- Hành động khóa/mở khóa hoặc xóa có xác nhận; trạng thái khóa dễ nhận biết. Không hiển thị mật khẩu hay dữ liệu nhạy cảm.

#### Quản lý bình luận `/admin/comments`

- Danh sách có tên phim, người bình luận, nội dung, thời điểm và nút xóa bình luận vi phạm.
- Trước khi xóa, hiện xác nhận; empty state khi không có bình luận.

#### Quản lý liên hệ `/admin/contacts`

- Danh sách có tên, email, tiêu đề, thời gian gửi và trạng thái đã đọc/chưa đọc.
- Xem nội dung trong trang chi tiết hoặc panel; hành động đánh dấu đã đọc và xóa. Dùng nhãn trạng thái dễ phân biệt.

### 5. Thành phần tái sử dụng và hành vi

- Tạo các component nhất quán: header/footer người xem, sidebar admin, card phim, chip thể loại, nút chính/phụ, form field, pagination, empty state, alert/toast, modal xác nhận xóa.
- Các liên kết bám đường dẫn trong tài liệu: `/`, `/movies`, `/categories/{slug}`, `/search?q=`, `/movies/{slug}`, `/register`, `/login`, `/contact`, `/watch/{slug}`, `/favorites`, `/profile`, `/admin` và các trang quản lý tương ứng.
- Quyền truy cập phải thể hiện trong UI: khách xem nội dung công khai; thành viên có thao tác bình luận/yêu thích/hồ sơ/xem phim theo quy tắc đồ án; chỉ admin thấy và vào được khu vực quản trị. Không dựa riêng vào ẩn nút để bảo vệ route.
- Form cần có nhãn, ví dụ nhập hợp lý, lỗi nằm sát trường và trạng thái gửi thành công. Các thao tác thêm/bỏ yêu thích, gửi bình luận, cập nhật hồ sơ và liên hệ cần phản hồi trực quan.
- Xóa phim có thể kéo theo bình luận, yêu thích và tập phim; giao diện xác nhận nên nói rõ hệ quả trước khi người dùng xác nhận.
- Không tạo dữ liệu giả gây hiểu nhầm. Dữ liệu demo nên là vài phim/ thể loại mẫu phù hợp để trình bày đồ án; dùng poster và video hợp pháp hoặc placeholder có chủ đích.

### 6. Responsive, tiếp cận và trạng thái

- Desktop: header đầy đủ, hero phim rộng, lưới poster nhiều cột, admin sidebar cố định.
- Tablet: giảm số cột phim, giữ các điều khiển lọc/tìm kiếm dễ truy cập, admin sidebar có thể thu gọn.
- Điện thoại: header chuyển thành logo, tìm kiếm và menu gọn; lưới 2 cột tùy chiều rộng; hero xếp dọc hoặc dùng ảnh cover gọn; form gần toàn chiều rộng; trình phát co theo màn hình; bảng admin chuyển thành danh sách thẻ hoặc cho cuộn ngang có kiểm soát.
- Không để tràn ngang, chữ bị cắt, nút khó bấm hoặc nội dung thiết yếu chỉ xuất hiện khi hover. Tôn trọng `prefers-reduced-motion`; hiệu ứng không được cản trở thao tác.
- Dùng HTML ngữ nghĩa, cấu trúc tiêu đề đúng cấp, alt text mô tả poster, focus bàn phím rõ, màu chữ đủ tương phản và thông báo trạng thái có thể nhận biết bởi công nghệ hỗ trợ.

### 7. Kết quả cần tạo

Tạo bản thiết kế đầy đủ cho các trang chính của người xem và admin, thể hiện ít nhất: trang chủ, danh sách/tìm kiếm phim, chi tiết phim kèm bình luận, trang xem phim, đăng nhập/đăng ký, yêu thích, hồ sơ, liên hệ, dashboard admin, quản lý phim, thể loại, người dùng, bình luận và liên hệ. Nếu công cụ chỉ tạo một màn hình, hãy ưu tiên trang chủ và đồng thời trình bày hệ thống component cùng mô tả các trang còn lại.

Thiết kế phải dễ chuyển thành Blade + Bootstrap 5: bố cục theo container/grid, component có thể tái sử dụng, nội dung tách biệt khỏi trang trí, trạng thái tương tác cụ thể. Đưa ra desktop và mobile cho các màn hình quan trọng. Toàn bộ nhãn giao diện, dữ liệu ví dụ và thông báo phải bằng tiếng Việt tự nhiên, có dấu.

### 8. Tiêu chí hoàn thành

- Người dùng hiểu ngay cách tìm phim, lọc thể loại, mở chi tiết và đi tới trang xem.
- Các chức năng khách/thành viên/admin phân biệt rõ và đúng phạm vi đặc tả.
- Thông tin phim dùng đúng dữ liệu có trong mô hình: poster, mô tả, năm, thời lượng, thể loại, đạo diễn, diễn viên, trailer/video, lượt xem và trạng thái nổi bật khi có.
- Bình luận chỉ cho chủ sở hữu sửa/xóa; yêu thích không trùng một phim; tài khoản bị khóa có trạng thái giải thích; admin có màn CRUD và quản lý phản hồi.
- Có trạng thái rỗng, lỗi, thành công và xác nhận cho các thao tác quan trọng.
- Giao diện responsive, hỗ trợ tiếng Việt, dễ đọc và có thể hiện thực bằng Laravel Blade + Bootstrap 5.
- Không xuất hiện tính năng nằm ngoài phạm vi như thanh toán/VIP, tải phim, AI, đánh giá sao hoặc phụ đề đa ngôn ngữ.

### Ghi chú cần chốt từ tài liệu đặc tả

Tài liệu còn để mở một số quyết định có ảnh hưởng đến giao diện: khách có được xem phim hay phải đăng nhập; hệ thống có phim bộ/tập phim hay chỉ một video mỗi phim; video dùng file mẫu hay nhúng liên kết; có triển khai thống kê admin hay không. Prompt trên giữ thiết kế linh hoạt cho các lựa chọn này: dùng video/episode khi có dữ liệu, hiển thị trạng thái phù hợp khi thiếu, và không tự giả định khách được xem phim miễn phí. Trước khi code, nên chốt các điểm này và xác nhận framework/PHP tương thích như ghi trong tài liệu.
