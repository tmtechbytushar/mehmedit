<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Service;
use App\Support\ContentFile;
use Illuminate\Database\Seeder;

/**
 * The long text, questions and search titles of the services: database/seeders/services/<slug>.md.
 * Safe to run again: it only fills what is still empty.
 */
class ServiceContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (glob(database_path('seeders/services/*.md')) ?: [] as $file) {
            $service = Service::query()->where('slug', basename($file, '.md'))->first();
            if ($service === null) {
                continue;
            }

            $content = ContentFile::read($file);
            $new = [
                'seo_title' => $content['title'], 'seo_description' => $content['description'],
                'details' => $content['body'], 'faq' => $content['faq'],
            ];

            $service->update(array_filter($new, fn (string $field): bool => blank($service->getAttribute($field)), ARRAY_FILTER_USE_KEY));
        }
    }
}
