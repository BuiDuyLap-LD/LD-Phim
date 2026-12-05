<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Episode;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@cinewave.vn'],
            [
                'name' => 'Quản trị viên CineWave',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $members = [
            User::updateOrCreate(
                ['email' => 'minhanh@cinewave.vn'],
                ['name' => 'Nguyễn Minh Anh', 'password' => Hash::make('User@123'), 'role' => 'user', 'is_active' => true]
            ),
            User::updateOrCreate(
                ['email' => 'quocbao@cinewave.vn'],
                ['name' => 'Trần Quốc Bảo', 'password' => Hash::make('User@123'), 'role' => 'user', 'is_active' => true]
            ),
            User::updateOrCreate(
                ['email' => 'thutrang@cinewave.vn'],
                ['name' => 'Lê Thu Trang', 'password' => Hash::make('User@123'), 'role' => 'user', 'is_active' => true]
            ),
            User::updateOrCreate(
                ['email' => 'locked@cinewave.vn'],
                ['name' => 'Tài khoản bị khóa', 'password' => Hash::make('User@123'), 'role' => 'user', 'is_active' => false]
            ),
        ];

        // 2. Categories
        $categoryData = [
            ['name' => 'Hành động', 'slug' => 'hanh-dong'],
            ['name' => 'Khoa học viễn tưởng', 'slug' => 'khoa-hoc-vien-tuong'],
            ['name' => 'Tình cảm', 'slug' => 'tinh-cam'],
            ['name' => 'Hài hước', 'slug' => 'hai-huoc'],
            ['name' => 'Kinh dị', 'slug' => 'kinh-di'],
            ['name' => 'Hoạt hình', 'slug' => 'hoat-hinh'],
            ['name' => 'Phiêu lưu', 'slug' => 'phieu-luu'],
        ];

        $categories = [];
        foreach ($categoryData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Generate artistic SVG posters in storage/app/public/movies/posters/
        $moviesData = [
            [
                'title' => 'Chân Trời Thép (Tears of Steel)',
                'slug' => 'chan-troi-thep',
                'description' => 'Trong một thế giới tương lai tại Amsterdam, nhóm chiến binh và nhà khoa học hợp lực để ngăn chặn sự trỗi dậy của đội quân người máy khổng lồ.',
                'release_year' => 2024,
                'duration' => 12,
                'director' => 'Ian Hubert',
                'actors' => 'Derek de Lint, Sergio Hasselbaink, Rogier Schippers',
                'views' => 1420,
                'is_featured' => true,
                'trailer_url' => 'https://www.youtube.com/watch?v=R6MlUcmOul8',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/TearsOfSteel.mp4',
                'cats' => ['khoa-hoc-vien-tuong', 'hanh-dong'],
                'palette' => ['#0f172a', '#e11d48', '#f59e0b'],
            ],
            [
                'title' => 'Nữ Chiến Binh Sintel',
                'slug' => 'nu-chien-binh-sintel',
                'description' => 'Hành trình đơn độc vượt qua bão tuyết và sa mạc của cô gái trẻ Sintel để tìm lại chú rồng nhỏ Scales bị bắt cóc.',
                'release_year' => 2023,
                'duration' => 15,
                'director' => 'Colin Levy',
                'actors' => 'Halina Reijn, Thom Hoffman',
                'views' => 1890,
                'is_featured' => true,
                'trailer_url' => 'https://www.youtube.com/watch?v=eRsGyueVLvQ',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/Sintel.mp4',
                'cats' => ['hoat-hinh', 'phieu-luu'],
                'palette' => ['#1a1025', '#f59e0b', '#fb7185'],
            ],
            [
                'title' => 'Khu Rừng Của Buck Bunny',
                'slug' => 'khu-rung-cua-buck-bunny',
                'description' => 'Chú thỏ khổng lồ hiền lành Big Buck Bunny quyết định dạy cho ba kẻ bắt nạt trong rừng một bài học nhớ đời bằng những cái bẫy hài hước.',
                'release_year' => 2022,
                'duration' => 10,
                'director' => 'Sacha Goedegebure',
                'actors' => 'Hoạt hình 3D Blender',
                'views' => 2350,
                'is_featured' => true,
                'trailer_url' => 'https://www.youtube.com/watch?v=YE7VzlLtp-4',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'cats' => ['hoat-hinh', 'hai-huoc'],
                'palette' => ['#064e3b', '#10b981', '#fbbf24'],
            ],
            [
                'title' => 'Giấc Mơ Voi Khổng Lồ',
                'slug' => 'giac-mo-voi-khong-lo',
                'description' => 'Hai nhân vật Emo và Proog bước vào cỗ máy cơ khí siêu thực, nơi ranh giới giữa trí tưởng tượng và thực tại dần sụp đổ.',
                'release_year' => 2021,
                'duration' => 11,
                'director' => 'Bassam Kurdali',
                'actors' => 'Cas Jansen, Tygo Gernandt',
                'views' => 760,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4',
                'cats' => ['khoa-hoc-vien-tuong', 'hoat-hinh'],
                'palette' => ['#1e1b4b', '#6366f1', '#38bdf8'],
            ],
            [
                'title' => 'Đêm Mưa Trên Phố Cổ',
                'slug' => 'dem-mua-tren-pho-co',
                'description' => 'Câu chuyện tình nhẹ nhàng giữa hai người bạn cũ tình cờ gặp lại nhau trong một hiệu sách nhỏ vào đêm mưa cuối thu.',
                'release_year' => 2025,
                'duration' => 98,
                'director' => 'Nguyễn Quang Dũng',
                'actors' => 'Minh Hằng, Lương Mạnh Hải, Bảo Anh',
                'views' => 940,
                'is_featured' => true,
                'trailer_url' => 'https://www.youtube.com/watch?v=YE7VzlLtp-4',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
                'cats' => ['tinh-cam'],
                'palette' => ['#1f1218', '#ec4899', '#f59e0b'],
            ],
            [
                'title' => 'Biệt Đội Tốc Độ Đêm',
                'slug' => 'biet-doi-toc-do-dem',
                'description' => 'Những tay đua ngầm buộc phải thực hiện phi vụ giải cứu con tin xuyên qua những cung đường đèo hiểm trở trong đêm tối.',
                'release_year' => 2024,
                'duration' => 115,
                'director' => 'Trần Bảo Sơn',
                'actors' => 'Ngô Thanh Vân, Johnny Trí Nguyễn',
                'views' => 1120,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
                'cats' => ['hanh-dong', 'phieu-luu'],
                'palette' => ['#18181b', '#ef4444', '#f97316'],
            ],
            [
                'title' => 'Căn Nhà Cuối Hẻm',
                'slug' => 'can-nha-cuoi-hem',
                'description' => 'Một nhóm sinh viên kiến trúc thuê lại căn biệt thự bỏ hoang để làm đồ án, nhưng những tiếng bước chân lúc nửa đêm bắt đầu xuất hiện.',
                'release_year' => 2024,
                'duration' => 104,
                'director' => 'Lê Văn Kiệt',
                'actors' => 'Kaity Nguyễn, Quốc Huy',
                'views' => 835,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
                'cats' => ['kinh-di'],
                'palette' => ['#09090b', '#991b1b', '#a3e635'],
            ],
            [
                'title' => 'Chuyến Tàu Xuyên Ngân Hà',
                'slug' => 'chuyen-tau-xuyen-ngan-ha',
                'description' => 'Loạt phim phiêu lưu viễn tưởng nhiều tập theo chân thủy thủ đoàn tàu vũ trụ Aurora tìm kiếm hành tinh mới cho nhân loại.',
                'release_year' => 2025,
                'duration' => 45,
                'director' => 'Vũ Ngọc Đãng',
                'actors' => 'Liên Bỉnh Phát, Jun Vũ, Hứa Vĩ Văn',
                'views' => 1675,
                'is_featured' => true,
                'trailer_url' => 'https://www.youtube.com/watch?v=R6MlUcmOul8',
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoy.mp4',
                'cats' => ['khoa-hoc-vien-tuong', 'phieu-luu'],
                'palette' => ['#0c192c', '#0ea5e9', '#eab308'],
                'has_episodes' => true,
            ],
            [
                'title' => 'Kỳ Nghỉ Bất Ổn',
                'slug' => 'ky-nghi-bat-on',
                'description' => 'Chuyến du lịch gia đình tưởng chừng yên bình biến thành chuỗi tình huống dở khóc dở cười khi cả nhà bị lạc trên đảo hoang.',
                'release_year' => 2023,
                'duration' => 95,
                'director' => 'Đức Thịnh',
                'actors' => 'Trấn Thành, Thu Trang, Tiến Luật',
                'views' => 1290,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4',
                'cats' => ['hai-huoc', 'phieu-luu'],
                'palette' => ['#1e293b', '#f59e0b', '#22d3ee'],
            ],
            [
                'title' => 'Mật Mã Bóng Tối',
                'slug' => 'mat-ma-bong-toi',
                'description' => 'Một chuyên gia giải mã phát hiện ra thông điệp bí ẩn ẩn giấu trong các bức ảnh vệ tinh cũ, dẫn đến cuộc truy đuổi nghẹt thở.',
                'release_year' => 2025,
                'duration' => 122,
                'director' => 'Charlie Nguyễn',
                'actors' => 'Thái Hòa, Diễm My 9x',
                'views' => 610,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4',
                'cats' => ['hanh-dong', 'kinh-di'],
                'palette' => ['#111827', '#64748b', '#f43f5e'],
            ],
            [
                'title' => 'Bản Giao Hưởng Mùa Hạ',
                'slug' => 'ban-giao-huong-mua-ha',
                'description' => 'Hai nghệ sĩ trẻ cùng nhau chuẩn bị cho buổi hòa nhạc lớn nhất đời mình giữa những thử thách của tuổi trẻ và ước mơ.',
                'release_year' => 2022,
                'duration' => 108,
                'director' => 'Phan Gia Nhật Linh',
                'actors' => 'Avin Lu, Hoàng Hà',
                'views' => 520,
                'is_featured' => false,
                'trailer_url' => null,
                'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WeAreGoingOnBullrun.mp4',
                'cats' => ['tinh-cam', 'hai-huoc'],
                'palette' => ['#172554', '#fb923c', '#fde047'],
            ],
            [
                'title' => 'Huyền Thoại Thung Lũng Sương Mù (Sắp chiếu)',
                'slug' => 'huyen-thoai-thung-lung-suong-mu',
                'description' => 'Dự án phim điện ảnh đang hoàn thiện hậu kỳ. Hiện chỉ có thông tin giới thiệu và chưa có tệp video phát hành.',
                'release_year' => 2026,
                'duration' => 130,
                'director' => 'Victor Vũ',
                'actors' => 'Thuận Nguyễn, Đinh Ngọc Diệp',
                'views' => 180,
                'is_featured' => false,
                'trailer_url' => 'https://www.youtube.com/watch?v=eRsGyueVLvQ',
                'video_url' => null,
                'cats' => ['phieu-luu', 'kinh-di'],
                'palette' => ['#0f172a', '#475569', '#94a3b8'],
            ],
        ];

        $createdMovies = [];
        foreach ($moviesData as $idx => $m) {
            $posterRelPath = 'movies/posters/poster-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '.svg';
            $svg = $this->generatePosterSvg($m['title'], $m['release_year'], $m['palette']);
            Storage::disk('public')->put($posterRelPath, $svg);

            $movie = Movie::updateOrCreate(
                ['slug' => $m['slug']],
                [
                    'title' => $m['title'],
                    'description' => $m['description'],
                    'poster' => $posterRelPath,
                    'trailer_url' => $m['trailer_url'],
                    'video_url' => $m['video_url'],
                    'release_year' => $m['release_year'],
                    'duration' => $m['duration'],
                    'director' => $m['director'],
                    'actors' => $m['actors'],
                    'views' => $m['views'],
                    'is_featured' => $m['is_featured'],
                ]
            );

            $catIds = collect($m['cats'])->map(fn ($s) => $categories[$s]->id)->all();
            $movie->categories()->sync($catIds);

            if (! empty($m['has_episodes'])) {
                $episodes = [
                    ['episode_number' => 1, 'title' => 'Tập 1: Khởi hành từ quỹ đạo', 'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoy.mp4'],
                    ['episode_number' => 2, 'title' => 'Tập 2: Tín hiệu ngoài không gian', 'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4'],
                    ['episode_number' => 3, 'title' => 'Tập 3: Vượt qua vành đai thiên thạch', 'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4'],
                ];
                foreach ($episodes as $ep) {
                    Episode::updateOrCreate(
                        ['movie_id' => $movie->id, 'episode_number' => $ep['episode_number']],
                        ['title' => $ep['title'], 'video_url' => $ep['video_url']]
                    );
                }
            }

            $createdMovies[] = $movie;
        }

        // 4. Comments
        if (Comment::count() === 0) {
            $sampleComments = [
                ['user_id' => $members[0]->id, 'movie_id' => $createdMovies[0]->id, 'content' => 'Kỹ xảo và ánh sáng quá ấn tượng, xem rất cuốn từ đầu đến cuối!'],
                ['user_id' => $members[1]->id, 'movie_id' => $createdMovies[0]->id, 'content' => 'Âm thanh sống động, nhịp phim nhanh và kịch tính.'],
                ['user_id' => $members[2]->id, 'movie_id' => $createdMovies[1]->id, 'content' => 'Cốt truyện cảm động, tạo hình nhân vật Sintel rất đẹp.'],
                ['user_id' => $members[0]->id, 'movie_id' => $createdMovies[2]->id, 'content' => 'Phim hoạt hình giải trí nhẹ nhàng, cả nhà xem đều cười.'],
                ['user_id' => $members[1]->id, 'movie_id' => $createdMovies[4]->id, 'content' => 'Bối cảnh phố cổ dưới mưa lên hình rất thơ và điện ảnh.'],
                ['user_id' => $members[2]->id, 'movie_id' => $createdMovies[7]->id, 'content' => 'Hóng tập tiếp theo của Chuyến Tàu Xuyên Ngân Hà!'],
            ];
            foreach ($sampleComments as $c) {
                Comment::create($c);
            }
        }

        // 5. Favorites
        $members[0]->favorites()->syncWithoutDetaching([
            $createdMovies[0]->id => ['created_at' => now()],
            $createdMovies[1]->id => ['created_at' => now()],
            $createdMovies[7]->id => ['created_at' => now()],
        ]);

        // 6. Contacts
        if (Contact::count() === 0) {
            Contact::create([
                'name' => 'Phạm Hoàng Nam',
                'email' => 'nampham@example.com',
                'subject' => 'Góp ý giao diện CineWave',
                'message' => 'Giao diện tối rất dịu mắt khi xem phim buổi tối, hiệu ứng chuyển động mượt mà.',
                'is_read' => true,
            ]);
            Contact::create([
                'name' => 'Võ Thị Mai',
                'email' => 'maivo@example.com',
                'subject' => 'Đề xuất thêm phim tài liệu',
                'message' => 'Mong admin bổ sung thêm chuyên mục phim tài liệu khoa học trong thời gian tới.',
                'is_read' => false,
            ]);
            Contact::create([
                'name' => 'Đỗ Hữu Tín',
                'email' => 'tindo@example.com',
                'subject' => 'Báo lỗi liên kết tập 2',
                'message' => 'Mình kiểm tra thử trang liên hệ cho đồ án, dữ liệu lưu rất tốt.',
                'is_read' => false,
            ]);
        }
    }

    private function generatePosterSvg(string $title, int $year, array $palette): string
    {
        [$bg, $accent1, $accent2] = $palette;
        $safeTitle = htmlspecialchars($title, ENT_XML1, 'UTF-8');
        $words = preg_split('/\s+/u', $safeTitle) ?: [$safeTitle];
        $lines = [];
        $current = '';
        foreach ($words as $w) {
            if (mb_strlen($current . ' ' . $w) > 18 && $current !== '') {
                $lines[] = trim($current);
                $current = $w;
            } else {
                $current .= ' ' . $w;
            }
        }
        if ($current !== '') {
            $lines[] = trim($current);
        }
        $lines = array_slice($lines, 0, 3);
        $tspans = '';
        foreach ($lines as $i => $line) {
            $y = 430 + ($i * 34);
            $tspans .= "<text x=\"36\" y=\"{$y}\" font-family=\"system-ui, -apple-system, 'Segoe UI', sans-serif\" font-size=\"26\" font-weight=\"800\" fill=\"#f8fafc\">{$line}</text>";
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 600" width="400" height="600">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg}"/>
      <stop offset="65%" stop-color="{$accent1}" stop-opacity="0.45"/>
      <stop offset="100%" stop-color="#090d16"/>
    </linearGradient>
    <radialGradient id="orb" cx="72%" cy="28%" r="45%">
      <stop offset="0%" stop-color="{$accent2}" stop-opacity="0.7"/>
      <stop offset="100%" stop-color="{$accent2}" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <rect width="400" height="600" fill="url(#g)"/>
  <circle cx="290" cy="170" r="170" fill="url(#orb)"/>
  <circle cx="100" cy="240" r="110" fill="{$accent1}" fill-opacity="0.18"/>
  <path d="M0 390 Q200 320 400 380 L400 600 L0 600 Z" fill="#070a12" fill-opacity="0.88"/>
  <rect x="36" y="36" width="84" height="28" rx="14" fill="#ffffff" fill-opacity="0.14"/>
  <text x="78" y="55" text-anchor="middle" font-family="system-ui, sans-serif" font-size="13" font-weight="700" fill="#fbbf24">{$year}</text>
  <text x="36" y="385" font-family="system-ui, sans-serif" font-size="12" letter-spacing="3" font-weight="700" fill="{$accent2}">CINEWAVE ORIGINAL</text>
  {$tspans}
</svg>
SVG;
    }
}
