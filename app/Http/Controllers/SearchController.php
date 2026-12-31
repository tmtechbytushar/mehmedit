<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->query('q');
        $query = is_string($query) ? Str::limit(trim($query), 80, '') : '';
        $results = mb_strlen($query) >= 2 ? $this->search($query) : collect();

        return view($request->ajax() ? 'partials.search-results' : 'pages.search', compact('query', 'results'));
    }

    /** @return Collection<int, array{type: string, title: string, text: string, url: string}> */
    private function search(string $query): Collection
    {
        // The catalogue is small, so matching in PHP keeps Bangla text in JSON columns
        // searchable the same way on SQLite and MySQL.
        $needle = mb_strtolower($query);
        $sources = [
            ['services.show', 'service', 'tagline', 'name', Service::query()->active()->get(['id', 'slug', 'name', 'tagline'])],
            [null, 'tool', 'tagline', 'name', Tool::query()->active()->get(['id', 'url', 'name', 'tagline'])],
            ['projects.show', 'project', 'summary', 'title', Project::query()->published()->limit(300)->get(['id', 'slug', 'title', 'summary'])],
            ['posts.show', 'post', 'excerpt', 'title', Post::query()->published()->limit(300)->get(['id', 'slug', 'title', 'excerpt'])],
        ];

        return collect($sources)->flatMap(fn (array $source): Collection => $source[4]
            ->filter(fn ($item): bool => str_contains(mb_strtolower(implode(' ', [
                $item->slug ?? $item->url, ...array_filter(array_values($item->{$source[3]})), ...array_filter(array_values($item->{$source[2]})),
            ])), $needle))
            ->map(fn ($item): array => [
                'type' => $source[1],
                'title' => $item->t($source[3]),
                'text' => $item->t($source[2]),
                'url' => $source[0] ? lroute($source[0], $item->slug) : $item->url,
            ]))->take(12)->values();
    }
}
