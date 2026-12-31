<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Tool;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'services' => Service::query()->active()->get(),
            'hasTools' => Tool::query()->active()->exists(),
            'projects' => Project::query()->published()->limit(3)->get(),
            'posts' => Post::query()->published()->limit(3)->get(),
        ]);
    }

    public function tools(): View
    {
        return view('pages.tools', ['tools' => Tool::query()->active()->get()->groupBy('category')]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function privacy(): View
    {
        return view('pages.legal', ['page' => 'privacy']);
    }

    public function terms(): View
    {
        return view('pages.legal', ['page' => 'terms']);
    }
}
