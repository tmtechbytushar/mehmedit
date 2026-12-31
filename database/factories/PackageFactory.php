<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Package;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Package> */
class PackageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'name' => ['bn' => 'শুরু', 'en' => 'Starter'],
            'features' => ['bn' => ['একটা'], 'en' => ['One']],
            'price_minor' => 55000,
            'sort' => 0,
            'is_active' => true,
        ];
    }
}
