<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InquiryStatus;
use App\Models\Concerns\RecordsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    use RecordsAdminActivity;

    protected $fillable = ['user_id', 'service_id', 'name', 'contact', 'message', 'status'];

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['status' => InquiryStatus::class];
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
