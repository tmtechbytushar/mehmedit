<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsAdminActivity;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory, HasTranslations, RecordsAdminActivity;

    protected $fillable = ['slug', 'name', 'tagline', 'body', 'deliverables', 'seo_title', 'seo_description', 'details', 'faq', 'sort', 'is_active'];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'tagline' => 'array',
            'body' => 'array',
            'deliverables' => 'array',
            'seo_title' => 'array',
            'seo_description' => 'array',
            'details' => 'array',
            'faq' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** @param Builder<Service> $query */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    /** @return HasMany<Package, $this> */
    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }
}
