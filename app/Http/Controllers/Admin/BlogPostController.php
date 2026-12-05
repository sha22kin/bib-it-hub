<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\BlogPost;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = BlogPost::latestFirst()->withCount('comments')
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%$s%"))
            ->paginate(15)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new BlogPost(['is_active' => true, 'published_at' => now(), 'author_name' => auth()->user()->name]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = BlogPost::create($this->validated($request));

        return redirect()->route('admin.posts.index')->with('ok', "“{$post->title}” published.");
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $oldSlug = $post->slug;
        $post->update($this->validated($request, $post));

        // Comments are linked by slug: keep them with the post
        if ($oldSlug !== $post->slug) {
            \App\Models\BlogComment::where('post', $oldSlug)->update(['post' => $post->slug]);
        }

        return redirect()->route('admin.posts.index')->with('ok', "“{$post->title}” saved.");
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        foreach (BlogPost::IMAGES as $field) {
            BlogPost::deleteFile($post->$field);
        }
        $post->comments()->delete();
        $post->delete();

        return redirect()->route('admin.posts.index')->with('ok', 'Post deleted.');
    }

    /** Image dropped into the editor: saved to storage, its URL goes back to the editor. */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate(['image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:4096']]);
        $path = $request->file('image')->store('blog/content', 'public');

        return response()->json(['url' => '/storage/'.$path]);
    }

    private function validated(Request $request, ?BlogPost $post = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $image = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'];
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:160', 'not_in:comments', Rule::unique('blog_posts', 'slug')->ignore($post)],
            'category' => ['nullable', 'string', 'max:100', Rule::in(array_filter([...Category::namesFor('blog'), $post?->category]))],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:100000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'author_name' => ['nullable', 'string', 'max:100'],
            'author_role' => ['nullable', 'string', 'max:100'],
            'author_bio' => ['nullable', 'string', 'max:1000'],
            'published_at' => ['nullable', 'date'],
            'image' => $image,
            'cover' => $image,
            'gallery_1' => $image,
            'gallery_2' => $image,
            'author_avatar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ]);

        // Editor HTML is cleaned (old plain-text bodies are kept as they are)
        if (Str::startsWith(ltrim((string) ($data['body'] ?? '')), '<')) {
            $data['body'] = HtmlSanitizer::clean($data['body']);
        }
        $data['tags'] = array_values(array_unique(array_filter(array_map('trim', explode(',', $data['tags'] ?? '')))));
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] ??= now()->toDateString();

        foreach (BlogPost::IMAGES as $field) {
            unset($data[$field]);
            if ($request->hasFile($field)) {
                BlogPost::deleteFile($post?->$field);
                $data[$field] = $request->file($field)->store('blog', 'public');
            } elseif ($request->boolean("remove_$field") && $post?->$field) {
                BlogPost::deleteFile($post->$field);
                $data[$field] = null;
            }
        }

        return $data;
    }
}
