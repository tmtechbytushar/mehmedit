<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\IsPublishable;
use App\Models\Concerns\RecordsAdminActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory, HasTranslations, IsPublishable, RecordsAdminActivity;

    protected $fillable = ['slug', 'title', 'summary', 'body', 'image', 'url', 'published_at'];

    protected function casts(): array
    {
        return ['title' => 'array', 'summary' => 'array', 'body' => 'array', 'published_at' => 'datetime'];
    }
}
