<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services.index', [
            'hasTools' => Tool::query()->active()->exists(),
            'services' => Service::query()->active()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::query()->active()
            ->with(['packages' => fn ($query) => $query->active()])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.services.show', [
            'service' => $service,
            'others' => Service::query()->active()->whereKeyNot($service->id)->get(),
            'posts' => Post::query()->mentioning("/services/$slug")->limit(3)->get(),
        ]);
    }
}
