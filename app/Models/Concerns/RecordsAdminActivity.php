<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\AdminActivity;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

/** Writes an audit row whenever a signed-in admin changes the model. */
trait RecordsAdminActivity
{
    public static function bootRecordsAdminActivity(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::registerModelEvent($event, function (self $model) use ($event): void {
                $admin = Auth::guard('admin')->user();

                if ($admin === null) {
                    return;
                }

                AdminActivity::create([
                    'admin_id' => $admin->getAuthIdentifier(),
                    'action' => $event,
                    'subject_type' => class_basename($model),
                    'subject_id' => (string) $model->getKey(),
                    'changes' => $event === 'updated'
                        ? array_keys(Arr::except($model->getChanges(), ['updated_at']))
                        : null,
                    'ip' => request()->ip(),
                    'created_at' => now(),
                ]);
            });
        }
    }
}
