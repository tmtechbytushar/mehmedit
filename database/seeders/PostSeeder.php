<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Post;
use App\Support\ContentFile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The first blog posts: database/seeders/posts/NN-slug.md, with a cover photo of the same slug.
 * Safe to run again: a post that exists is left as the admin panel has it.
 */
class PostSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(database_path('seeders/posts/*.md')) ?: [];

        foreach ($files as $i => $file) {
            $slug = Str::after(basename($file, '.md'), '-');
            if (Post::query()->where('slug', $slug)->exists()) {
                continue;
            }

            $image = "posts/$slug.jpg";
            $cover = database_path("seeders/posts/$slug.jpg");
            if (is_file($cover)) {
                Storage::disk('public')->put($image, (string) file_get_contents($cover));
            }

            $content = ContentFile::read($file);

            Post::query()->create([
                'title' => $content['title'], 'excerpt' => $content['description'], 'body' => $content['body'], 'slug' => $slug, 'image' => is_file($cover) ? $image : null,
                // A minute apart, 01 first in the list
                'published_at' => now()->subMinutes($i + 1),
            ]);
        }
    }
}
