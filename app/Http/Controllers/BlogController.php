<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('s'));
        $category = trim((string) $request->query('category'));
        $tag = trim((string) $request->query('tag'));

        $posts = BlogPost::active()->latestFirst()
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%$search%")
                ->orWhere('excerpt', 'like', "%$search%")
                ->orWhere('body', 'like', "%$search%")))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($tag !== '', fn ($q) => $q->whereJsonContains('tags', $tag))
            ->paginate(9)
            ->withQueryString();

        $filtered = $search !== '' || $category !== '' || $tag !== '';

        $featured = $filtered ? collect() : BlogPost::active()->latestFirst()->where('is_featured', true)->take(5)->get();

        return view('pages.blog', [
            'posts' => $posts,
            'featured' => $featured,
            'categories' => $posts->getCollection()->pluck('category')->filter()->unique()->values(),
            'filter' => array_filter(['Search' => $search, 'Category' => $category, 'Tag' => $tag], 'strlen'),
        ]);
    }

    public function show(BlogPost $post): View
    {
        abort_unless(BlogPost::active()->whereKey($post->id)->exists(), 404);

        $active = BlogPost::active();
        $newer = (clone $active)->where(fn ($q) => $q->where('published_at', '>', $post->published_at)
            ->orWhere(fn ($q) => $q->where('published_at', $post->published_at)->where('id', '>', $post->id)))
            ->orderBy('published_at')->orderBy('id')->first();
        $older = (clone $active)->where(fn ($q) => $q->where('published_at', '<', $post->published_at)
            ->orWhere(fn ($q) => $q->where('published_at', $post->published_at)->where('id', '<', $post->id)))
            ->latestFirst()->first();

        $related = BlogPost::active()->whereKeyNot($post->id)
            ->orderByRaw('category = ? desc', [$post->category])->latestFirst()->take(6)->get();

        return view('pages.blog-details', [
            'post' => $post,
            'comments' => $post->approvedComments()->get(),
            'previous' => $older,
            'next' => $newer,
            'related' => $related,
            'recent' => BlogPost::active()->latestFirst()->whereKeyNot($post->id)->take(3)->get(),
            'categories' => BlogPost::active()->whereNotNull('category')
                ->select('category', DB::raw('count(*) as total'))->groupBy('category')->orderBy('category')->get(),
            'tags' => BlogPost::active()->pluck('tags')->flatten()->filter()->unique()->take(12)->values(),
        ]);
    }

    /** Old template links: open the newest post. */
    public function latest(): RedirectResponse
    {
        $post = BlogPost::active()->latestFirst()->first();

        return $post ? redirect()->route('blog.show', $post) : redirect()->route('blog');
    }
}
