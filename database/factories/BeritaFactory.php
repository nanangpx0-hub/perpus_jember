<?php

namespace Database\Factories;

use App\Models\Berita;
use App\Models\BeritaCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @extends Factory<Berita>
 */
class BeritaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Model>
     */
    protected $model = Berita::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'nama_kegiatan' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'berita_category_id' => BeritaCategory::query()->inRandomOrder()->value('id'),
            'foto_kegiatan' => 'assets/images/bg-berita.webp',
            'tanggal_kegiatan' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'excerpt' => fake()->sentence(16),
            'narasi' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'status' => Berita::STATUS_PUBLISHED,
        ];
    }

    /**
     * Indicate that the news article is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Berita::STATUS_DRAFT,
        ]);
    }
}
