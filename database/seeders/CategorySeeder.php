<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const CATEGORIES = [
        ['name' => 'Fiksi', 'slug' => 'fiksi'],
        ['name' => 'Fiksi Ilmiah', 'slug' => 'fiksi-ilmiah'],
        ['name' => 'Misteri', 'slug' => 'misteri'],
        ['name' => 'Romansa', 'slug' => 'romansa'],
        ['name' => 'Fantasi', 'slug' => 'fantasi'],
        ['name' => 'Biografi', 'slug' => 'biografi'],
        ['name' => 'Pengembangan Diri', 'slug' => 'pengembangan-diri'],
        ['name' => 'Sejarah', 'slug' => 'sejarah'],
        ['name' => 'Anak', 'slug' => 'anak'],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
