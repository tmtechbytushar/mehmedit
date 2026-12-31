<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use App\Support\ContentFile;
use Illuminate\Contracts\View\View;

/** Pages for one kind of customer: resources/content/<slug>.md. Their short names are in site.landing. */
class LandingController extends Controller
{
    /** slug => its photo in public/img/props and the posts to read next */
    public const array PAGES = [
        'web-design-rajshahi' => ['website', ['google-business-profile-bangladesh', 'website-cost-bangladesh', 'start-online-business-bangladesh']],
        'ecommerce-website' => ['auto-payment', ['ecommerce-website-bangladesh', 'payment-gateway-bangladesh', 'website-cost-bangladesh']],
        'school-website' => ['website', ['school-coaching-website', 'how-to-make-a-website', 'website-cost-bangladesh']],
        'app-development' => ['bulk-sms', ['app-development-cost-bangladesh', 'wordpress-or-laravel', 'start-online-business-bangladesh']],
    ];

    public function __invoke(string $landing): View
    {
        $page = ContentFile::read(resource_path("content/$landing.md"));
        $locale = app()->getLocale();
        [$photo, $posts] = self::PAGES[$landing];

        return view('pages.landing', [
            'slug' => $landing,
            'page' => array_map(fn (array $texts): mixed => $texts[$locale], $page),
            'photo' => "img/props/$photo.webp",
            'services' => Service::query()->active()->get(['id', 'slug', 'name']),
            'posts' => Post::query()->published()->whereIn('slug', $posts)->get(),
        ]);
    }
}
