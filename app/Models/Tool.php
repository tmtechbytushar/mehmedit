<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsAdminActivity;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** One of the owner's own live sites, shown as a card that opens it. */
class Tool extends Model
{
    use HasTranslations, RecordsAdminActivity;

    /** Keys of site.tools.groups, in the order they are shown. */
    public const array CATEGORIES = ['automation', 'content', 'ai', 'market'];

    protected $fillable = ['url', 'category', 'name', 'tagline', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['name' => 'array', 'tagline' => 'array', 'is_active' => 'boolean'];
    }

    /** @param Builder<Tool> $query */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    public function host(): string
    {
        return (string) parse_url($this->url, PHP_URL_HOST);
    }
}
