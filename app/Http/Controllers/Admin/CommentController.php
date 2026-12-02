<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Moderasi komentar pembaca: lihat, cari, dan hapus (satu per satu atau massal).
 */
class CommentController extends Controller
{
    use HandlesBulkDelete;

    private function filtered(Request $request): Builder
    {
        return BlogComment::query()
            ->when($request->input('q'), fn ($q, $k) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$k}%")
                ->orWhere('body', 'like', "%{$k}%")
                ->orWhereHas('blog', fn ($b) => $b->where('title', 'like', "%{$k}%"))));
    }

    public function index(Request $request): View
    {
        $comments = $this->filtered($request)
            ->with('blog:id,title,slug')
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

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, BlogComment::class, $this->filtered($request),
            fn (BlogComment $comment) => (bool) $comment->delete(), 'komentar', 'admin.comments.index');
    }
}
