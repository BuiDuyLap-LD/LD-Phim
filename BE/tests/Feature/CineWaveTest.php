<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CineWaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $category = Category::create(['name' => 'Hành động', 'slug' => 'hanh-dong']);
        $movie = Movie::create([
            'title' => 'Phim Mẫu',
            'slug' => 'phim-mau',
            'release_year' => 2025,
            'is_featured' => true,
        ]);
        $movie->categories()->attach($category->id);

        $this->get('/')->assertStatus(200)->assertSee('LD-Phim');
        $this->get('/movies')->assertStatus(200)->assertSee('Phim Mẫu');
        $this->get('/categories/hanh-dong')->assertStatus(200)->assertSee('Phim Mẫu');
        $this->get('/movies/phim-mau')->assertStatus(200)->assertSee('Phim Mẫu');
        $this->get('/contact')->assertStatus(200);
    }

    public function test_tc01_register_with_duplicate_email_fails(): void
    {
        User::create([
            'name' => 'User One',
            'email' => 'dup@cinewave.vn',
            'password' => Hash::make('User@123'),
        ]);

        $response = $this->post('/register', [
            'name' => 'User Two',
            'email' => 'dup@cinewave.vn',
            'password' => 'User@123',
            'password_confirmation' => 'User@123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_tc02_and_tc03_login_wrong_password_and_locked_account(): void
    {
        User::create([
            'name' => 'Active User',
            'email' => 'active@cinewave.vn',
            'password' => Hash::make('User@123'),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Locked User',
            'email' => 'locked@cinewave.vn',
            'password' => Hash::make('User@123'),
            'is_active' => false,
        ]);

        // TC02: Wrong password
        $this->post('/login', [
            'email' => 'active@cinewave.vn',
            'password' => 'WrongPass',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // TC03: Locked account
        $this->post('/login', [
            'email' => 'locked@cinewave.vn',
            'password' => 'User@123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_tc04_member_cannot_access_admin(): void
    {
        $member = User::create([
            'name' => 'Member',
            'email' => 'member@cinewave.vn',
            'password' => Hash::make('User@123'),
            'role' => 'user',
        ]);

        $this->actingAs($member)->get('/admin')->assertStatus(403);
    }

    public function test_tc05_tc06_tc07_admin_movie_crud_and_cascade_delete(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@cinewave.vn',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
        ]);

        // TC06: Missing title
        $this->actingAs($admin)
            ->post('/admin/movies', ['title' => ''])
            ->assertSessionHasErrors('title');

        // TC05: Create movie
        $this->actingAs($admin)
            ->post('/admin/movies', [
                'title' => 'Phim Mới Admin',
                'release_year' => 2025,
                'duration' => 100,
            ])
            ->assertRedirect(route('admin.movies.index'));

        $movie = Movie::where('title', 'Phim Mới Admin')->firstOrFail();

        // Add comment & favorite
        Comment::create([
            'user_id' => $admin->id,
            'movie_id' => $movie->id,
            'content' => 'Bình luận test',
        ]);
        $admin->favorites()->attach($movie->id, ['created_at' => now()]);

        // TC07: Delete movie cascades comments & favorites
        $this->actingAs($admin)
            ->delete("/admin/movies/{$movie->id}")
            ->assertRedirect(route('admin.movies.index'));

        $this->assertDatabaseMissing('movies', ['id' => $movie->id]);
        $this->assertDatabaseMissing('comments', ['movie_id' => $movie->id]);
        $this->assertDatabaseMissing('favorites', ['movie_id' => $movie->id]);
    }

    public function test_tc08_search_no_results_shows_empty_state(): void
    {
        $this->get('/search?q=KhongTonTaiXYZ')
            ->assertStatus(200)
            ->assertSee('Không tìm thấy phim phù hợp');
    }

    public function test_tc09_watch_increments_views(): void
    {
        $member = User::create([
            'name' => 'Member',
            'email' => 'viewer@cinewave.vn',
            'password' => Hash::make('User@123'),
        ]);
        $movie = Movie::create([
            'title' => 'Phim Xem Thử',
            'slug' => 'phim-xem-thu',
            'views' => 5,
        ]);

        $this->actingAs($member)
            ->get('/watch/phim-xem-thu')
            ->assertStatus(200);

        $this->assertEquals(6, $movie->fresh()->views);
    }

    public function test_tc10_member_cannot_edit_other_users_comment(): void
    {
        $userA = User::create(['name' => 'A', 'email' => 'a@cinewave.vn', 'password' => Hash::make('User@123')]);
        $userB = User::create(['name' => 'B', 'email' => 'b@cinewave.vn', 'password' => Hash::make('User@123')]);
        $movie = Movie::create(['title' => 'Phim Test', 'slug' => 'phim-test']);
        $comment = Comment::create(['user_id' => $userA->id, 'movie_id' => $movie->id, 'content' => 'Của A']);

        $this->actingAs($userB)
            ->put("/comments/{$comment->id}", ['content' => 'B sửa'])
            ->assertStatus(403);
    }

    public function test_tc11_favorite_same_movie_twice_stores_only_once(): void
    {
        $member = User::create(['name' => 'Member', 'email' => 'fav@cinewave.vn', 'password' => Hash::make('User@123')]);
        $movie = Movie::create(['title' => 'Phim Fav', 'slug' => 'phim-fav']);

        $this->actingAs($member)->post("/favorites/{$movie->id}")->assertRedirect();
        $this->actingAs($member)->post("/favorites/{$movie->id}")->assertRedirect();

        $this->assertEquals(1, $member->favorites()->where('movie_id', $movie->id)->count());
    }
}
