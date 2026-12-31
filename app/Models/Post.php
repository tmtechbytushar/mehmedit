<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\IsPublishable;
use App\Models\Concerns\RecordsAdminActivity;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory, HasTranslations, IsPublishable, RecordsAdminActivity;

    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'image', 'published_at'];

    protected function casts(): array
    {
        return ['title' => 'array', 'excerpt' => 'array', 'body' => 'array', 'published_at' => 'datetime'];
    }

    /**
     * Published posts that link to the given page, written without "/en".
     *
     * @param  Builder<Post>  $query
     */
    #[Scope]
    protected function mentioning(Builder $query, string $path): void
    {
        $query->published()->where('body->bn', 'like', '%href="'.$path.'"%');
    }
}
