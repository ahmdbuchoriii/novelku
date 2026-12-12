<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Novel;
use App\Models\User;
use Database\Seeders\NovelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNovelControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_edit_form_with_saved_novel_content(): void
    {
        $admin = $this->createUserWithRole('admin');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Kisah Senja', 'Cerita yang tersimpan.');

        $response = $this->actingAs($admin)
            ->get(route('admin.novels.edit', $novel));

        $response->assertOk()
            ->assertSeeText('Edit Novel')
            ->assertSeeText('Cerita yang tersimpan.');
    }

    public function test_admin_can_update_novel_content(): void
    {
        $admin = $this->createUserWithRole('admin');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category);

        $response = $this->actingAs($admin)->put(route('admin.novels.update', $novel), [
            'category_id' => $category->id,
            'title' => 'Judul Diperbarui',
            'author' => 'Penulis Baru',
            'synopsis' => 'Sinopsis baru.',
            'content' => 'Bab baru berbahasa Indonesia.',
            'cover' => null,
        ]);

        $response->assertRedirectToRoute('admin.novels.index')
            ->assertSessionHas('success', 'Novel berhasil diperbarui.');
        $this->assertDatabaseHas('novels', [
            'id' => $novel->id,
            'title' => 'Judul Diperbarui',
            'content' => 'Bab baru berbahasa Indonesia.',
        ]);
    }

    public function test_update_requires_novel_content(): void
    {
        $admin = $this->createUserWithRole('admin');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Judul Lama', 'Isi lama.');

        $response = $this->from(route('admin.novels.edit', $novel))
            ->actingAs($admin)
            ->put(route('admin.novels.update', $novel), [
                'category_id' => $category->id,
                'title' => 'Judul Baru',
                'author' => 'Penulis',
                'synopsis' => 'Sinopsis.',
                'cover' => null,
            ]);

        $response->assertInvalid(['content']);
        $this->assertDatabaseHas('novels', [
            'id' => $novel->id,
            'title' => 'Judul Lama',
            'content' => 'Isi lama.',
        ]);
    }

    public function test_non_admin_cannot_update_novel_content(): void
    {
        $user = $this->createUserWithRole('user');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Judul Lama', 'Isi lama.');

        $response = $this->actingAs($user)->put(route('admin.novels.update', $novel), [
            'category_id' => $category->id,
            'title' => 'Judul Baru',
            'author' => 'Penulis',
            'synopsis' => 'Sinopsis.',
            'content' => 'Isi baru.',
            'cover' => null,
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('novels', [
            'id' => $novel->id,
            'title' => 'Judul Lama',
            'content' => 'Isi lama.',
        ]);
    }

    public function test_homepage_shows_at_most_two_novels_per_category(): void
    {
        $fantasyCategory = Category::query()->create(['name' => 'Fantasi']);
        $dramaCategory = Category::query()->create(['name' => 'Drama']);
        $this->createNovel($fantasyCategory, 'Fantasi Satu');
        $this->createNovel($fantasyCategory, 'Fantasi Dua');
        $this->createNovel($fantasyCategory, 'Fantasi Tiga');
        $this->createNovel($dramaCategory, 'Drama Satu');
        $this->createNovel($dramaCategory, 'Drama Dua');
        $this->createNovel($dramaCategory, 'Drama Tiga');

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText('Fantasi Dua')
            ->assertSeeText('Fantasi Tiga')
            ->assertDontSeeText('Fantasi Satu')
            ->assertSeeText('Drama Dua')
            ->assertSeeText('Drama Tiga')
            ->assertDontSeeText('Drama Satu');
    }

    public function test_guest_must_login_before_reading_a_novel(): void
    {
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Kisah Bandung', 'Bab pertama dimulai di Bandung.');

        $response = $this->get(route('novels.show', $novel));

        $response->assertRedirect(route('login'));
    }

    public function test_reader_can_read_the_novel_content_after_login(): void
    {
        $reader = $this->createUserWithRole('user');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Kisah Bandung', 'Bab pertama dimulai di Bandung.');

        $response = $this->actingAs($reader)->get(route('novels.show', $novel));

        $response->assertOk()
            ->assertSeeText('Isi Novel')
            ->assertSeeText('Bab pertama dimulai di Bandung.');
    }

    public function test_login_returns_reader_to_requested_novel(): void
    {
        $reader = $this->createUserWithRole('user');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Kisah Bandung', 'Bab pertama dimulai di Bandung.');

        $this->get(route('novels.show', $novel))
            ->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => $reader->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('novels.show', $novel));
    }

    public function test_reader_reading_progress_is_saved_and_restored(): void
    {
        $reader = $this->createUserWithRole('user');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Kisah Bandung', 'Bab panjang untuk dilanjutkan.');

        $this->actingAs($reader)->postJson(route('novels.progress', $novel), [
            'scroll_position' => 1250,
        ])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->actingAs($reader)->get(route('novels.show', $novel))
            ->assertOk()
            ->assertSeeText('1250');

        $this->assertDatabaseHas('reading_histories', [
            'user_id' => $reader->id,
            'novel_id' => $novel->id,
            'scroll_position' => 1250,
        ]);
    }

    public function test_reader_can_open_reading_history(): void
    {
        $reader = $this->createUserWithRole('user');
        $category = Category::query()->create(['name' => 'Drama']);
        $novel = $this->createNovel($category, 'Novel Riwayat');

        $this->actingAs($reader)->get(route('novels.show', $novel))->assertOk();

        $this->actingAs($reader)->get(route('novels.history'))
            ->assertOk()
            ->assertSeeText('Riwayat Membaca')
            ->assertSeeText('Novel Riwayat');
    }

    public function test_hujan_di_malioboro_story_has_a_complete_sequence(): void
    {
        $reader = $this->createUserWithRole('user');
        $this->seed(NovelSeeder::class);

        $novel = Novel::query()
            ->where('title', 'Hujan di Malioboro')
            ->firstOrFail();

        $this->actingAs($reader)->get(route('novels.show', $novel))
            ->assertOk()
            ->assertSeeText('BAB I - Toko di Tengah Hujan')
            ->assertSeeText('BAB VI - Hujan yang Pulang');

        $this->assertGreaterThan(2500, strlen($novel->content));
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createNovel(Category $category, string $title = 'Judul Novel', string $content = 'Isi cerita.'): Novel
    {
        return Novel::query()->create([
            'category_id' => $category->id,
            'title' => $title,
            'author' => 'Penulis Indonesia',
            'synopsis' => 'Sinopsis novel.',
            'content' => $content,
        ]);
    }
}
