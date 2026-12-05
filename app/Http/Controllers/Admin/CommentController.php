<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $comments = BlogComment::query()
            ->when($request->status === 'pending', fn ($q) => $q->where('approved', false))
            ->when($request->status === 'approved', fn ($q) => $q->where('approved', true))
            ->latest()->paginate(15)->withQueryString();

        $postTitles = \App\Models\BlogPost::whereIn('slug', $comments->pluck('post'))->pluck('title', 'slug');

        return view('admin.comments.index', compact('comments', 'postTitles'));
    }

    public function toggle(BlogComment $comment): RedirectResponse
    {
        $comment->approved = ! $comment->approved;
        $comment->save();

        return back()->with('ok', $comment->approved ? 'Comment approved.' : 'Comment hidden.');
    }

    public function destroy(BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('ok', 'Comment deleted.');
    }
}
