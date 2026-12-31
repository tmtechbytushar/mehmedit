<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $services = Service::query()->active()->get(['slug', 'updated_at']);
        $projects = Project::query()->published()->get(['slug', 'updated_at']);
        $posts = Post::query()->published()->get(['slug', 'image', 'updated_at']);

        $pages = collect([['home', []], ['services.index', []], ['tools', []], ['about', []], ['contact', []], ['privacy', []], ['terms', []]])
            ->when($projects->isNotEmpty(), fn ($c) => $c->push(['projects.index', []]))
            ->when($posts->isNotEmpty(), fn ($c) => $c->push(['posts.index', []]))
            ->concat(array_map(fn (string $slug): array => ['landing', $slug], array_keys(LandingController::PAGES)))
            ->map(fn (array $page): array => [...$page, null, null])
            ->concat($services->map(fn ($m): array => ['services.show', $m->slug, $m->updated_at, null]))
            ->concat($projects->map(fn ($m): array => ['projects.show', $m->slug, $m->updated_at, null]))
            ->concat($posts->map(fn ($m): array => ['posts.show', $m->slug, $m->updated_at, $m->imageUrl()]));

        return response()->view('sitemap', ['pages' => $pages])->header('Content-Type', 'application/xml');
    }
}
