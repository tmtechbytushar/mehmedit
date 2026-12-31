<?php

declare(strict_types=1);

namespace App\Providers;

use App\Database\PatientMySqlConnector;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Services\MehmedPay\MehmedPayClient;
use App\Support\SiteTextLoader;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\FileLoader;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('db.connector.mysql', PatientMySqlConnector::class);
        $this->app->extend('translation.loader', fn (FileLoader $loader): FileLoader => new SiteTextLoader($this->app['files'], $loader->paths()));
        $this->app->singleton(MehmedPayClient::class, fn (): MehmedPayClient => new MehmedPayClient(
            config('services.mehmedpay.key'),
            (string) config('services.mehmedpay.base_url'),
        ));
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        URL::forceHttps($this->app->isProduction());
        // Canonical links must never repeat another way of writing the address, such as /index.php/services
        URL::useOrigin($this->app->isProduction() ? (string) config('app.url') : null);

        Password::defaults(fn (): Password => $this->app->isProduction()
            ? Password::min(10)->letters()->numbers()->uncompromised()
            : Password::min(10)->letters()->numbers());

        $perIp = fn (int $perMinute) => fn (Request $request): Limit => Limit::perMinute($perMinute)->by($request->ip());

        RateLimiter::for('auth', fn (Request $request): Limit => $request->isMethod('GET')
            ? Limit::perMinute(60)->by('view:'.$request->ip())
            : Limit::perMinute(12)->by('submit:'.$request->ip()));
        RateLimiter::for('inquiry', fn (Request $request): array => [
            Limit::perMinute(3)->by('minute:'.$request->ip()),
            Limit::perDay(20)->by('day:'.$request->ip()),
        ]);
        RateLimiter::for('checkout', fn (Request $request): Limit => Limit::perMinute(10)->by((string) $request->user()?->id));
        RateLimiter::for('search', $perIp(60));
        RateLimiter::for('webhooks', $perIp(60));

        // Menu items for empty sections stay hidden until something is published.
        View::composer('components.layout', fn ($view) => $view->with([
            'hasProjects' => Project::query()->published()->exists(),
            'hasPosts' => Post::query()->published()->exists(),
            'footerServices' => Service::query()->active()->get(['id', 'slug', 'name']),
        ]));
    }
}
