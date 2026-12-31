<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminPath = config('app.admin_path');
        $isAdmin = $request->is($adminPath, $adminPath.'/*');
        $nonce = $isAdmin ? null : Vite::useCspNonce();

        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $headers->remove('X-Powered-By');

        if ($request->isSecure()) {
            $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        }

        if ($request->isSecure() && app()->isProduction()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Laravel's local debug page needs inline scripts; it never appears in production.
        if (! ($response->getStatusCode() >= 500 && config('app.debug'))) {
            $headers->set('Content-Security-Policy', $isAdmin ? $this->adminPolicy() : $this->publicPolicy((string) $nonce));
        }

        if ($isAdmin) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    private function publicPolicy(string $nonce): string
    {
        // The Vite dev server is another origin. It exists only on a developer's machine.
        $dev = app()->isLocal() && Vite::isRunningHot() ? ' '.rtrim((string) file_get_contents(Vite::hotFile())) : '';
        $devSocket = str_replace(' http', ' ws', $dev);
        $gateway = parse_url((string) config('services.mehmedpay.base_url'), PHP_URL_HOST);

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'{$dev}",
            $dev === '' ? "style-src 'self' 'nonce-{$nonce}'" : "style-src 'self' 'unsafe-inline'{$dev}",
            "img-src 'self' data:",
            "font-src 'self'{$dev}",
            "media-src 'self' blob:",
            "connect-src 'self'{$dev}{$devSocket}",
            "object-src 'none'",
            "base-uri 'self'",
            "frame-ancestors 'none'",
            "form-action 'self' https://{$gateway}",
        ]);
    }

    /** Filament's Alpine.js runtime needs eval and inline styles, so only the admin area allows them. */
    private function adminPolicy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "connect-src 'self'",
            "worker-src 'self' blob:",
            "object-src 'none'",
            "base-uri 'self'",
            "frame-ancestors 'none'",
            "form-action 'self'",
        ]);
    }
}
