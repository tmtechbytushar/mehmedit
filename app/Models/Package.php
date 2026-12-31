<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\RecordsAdminActivity;
use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Package extends Model
{
    use HasFactory, HasTranslations, RecordsAdminActivity;

    protected $fillable = ['service_id', 'name', 'features', 'price_minor', 'currency', 'sort', 'is_active'];

    protected $attributes = ['currency' => 'BDT', 'is_active' => true];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'features' => 'array',
            'price_minor' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** @param Builder<Package> $query */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function price(): string
    {
        return Money::format($this->price_minor);
    }
}
