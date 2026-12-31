<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'name' => ['bn' => 'সার্ভিস', 'en' => 'Service'],
            'tagline' => ['bn' => 'এক লাইন', 'en' => 'One line'],
            'body' => ['bn' => '<p>বিস্তারিত</p>', 'en' => '<p>Details</p>'],
            'deliverables' => ['bn' => ['একটা জিনিস'], 'en' => ['One thing']],
            'sort' => 0,
            'is_active' => true,
        ];
    }
}
