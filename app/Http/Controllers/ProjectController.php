<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()->published()->paginate(12);
        abort_if($projects->isEmpty() && $projects->currentPage() > 1, 404);

        return view('pages.projects.index', ['projects' => $projects]);
    }

    public function show(string $slug): View
    {
        return view('pages.projects.show', [
            'project' => Project::query()->published()->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
