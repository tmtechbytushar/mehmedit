<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

// Shared hosting has no long-running workers, so one cron entry drives the queue.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping(5);
Schedule::command('queue:prune-failed --hours=720')->daily();
