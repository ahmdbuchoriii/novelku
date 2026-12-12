<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\NovelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NovelSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_creates_two_stories_per_category_and_is_idempotent(): void
    {
        $seeder = new NovelSeeder();
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('novels', 10);
        $this->assertSame(
            [
                'Drama' => 2,
                'Fantasi' => 2,
                'Horor' => 2,
                'Komedi' => 2,
                'Romance' => 2,
            ],
            Category::query()
                ->withCount('novels')
                ->orderBy('name')
                ->pluck('novels_count', 'name')
                ->all(),
        );
    }
}
