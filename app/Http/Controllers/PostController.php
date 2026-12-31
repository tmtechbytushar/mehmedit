<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->published()->paginate(13);
        abort_if($posts->isEmpty() && $posts->currentPage() > 1, 404);

        return view('pages.posts.index', ['posts' => $posts]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->firstOrFail();

        return view('pages.posts.show', [
            'post' => $post,
            // The three published next to it, so that every post is linked from others
            'related' => Post::query()->published()->whereKeyNot($post->id)->get(['id', 'slug', 'title', 'excerpt', 'image', 'published_at'])
                ->sortBy(fn (Post $other): int => (int) abs($other->id - $post->id))->take(3),
        ]);
    }
}
