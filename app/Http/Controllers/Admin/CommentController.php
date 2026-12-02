<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Moderasi komentar pembaca: lihat, cari, dan hapus.
 */
class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $comments = BlogComment::query()
            ->with('blog:id,title,slug')
            ->when($request->query('q'), fn ($q, $k) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$k}%")
                ->orWhere('body', 'like', "%{$k}%")
                ->orWhereHas('blog', fn ($b) => $b->where('title', 'like', "%{$k}%"))))
            ->orderBy('created_at', $request->query('sort') === 'oldest' ? 'asc' : 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.comments.index', ['comments' => $comments]);
    }

    public function destroy(BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', "Komentar dari \"{$comment->name}\" berhasil dihapus.");
    }
}
