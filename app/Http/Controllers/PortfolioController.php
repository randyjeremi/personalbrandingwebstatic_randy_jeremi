<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Daftar karya dari database + pencarian, filter kategori, pengurutan, dan pagination.
     * Contoh URL: /portfolio?q=figma&category=uiux&sort=title_asc&page=2
     */
    public function index(Request $request): View
    {
        $projects = Portfolio::query()
            ->with('technologies')
            ->search($request->query('q'))
            ->inCategory($request->query('category'))
            ->sorted($request->query('sort'))
            ->paginate(9)
            ->withQueryString();   // pertahankan ?q, ?sort, ?category saat pindah halaman

        // Kategori yang benar-benar dipakai, untuk pilihan filter: [kode => label].
        $categories = Portfolio::query()->distinct()->orderBy('category')->pluck('category')
            ->mapWithKeys(fn (string $c) => [$c => Portfolio::categoryLabel($c)]);

        return view('portfolio.index', [
            'projects' => $projects,
            'categories' => $categories,
            'sorts' => Portfolio::SORTS,
        ]);
    }

    /**
     * Detail karya. {portfolio:slug} di route → Laravel otomatis mencari berdasarkan slug
     * dan menampilkan 404 jika tidak ditemukan.
     */
    public function show(Portfolio $portfolio): View
    {
        $portfolio->load('technologies', 'images');

        // Karya berikutnya (lebih lama); kembali ke yang terbaru jika sudah paling akhir.
        $next = Portfolio::query()
            ->whereKeyNot($portfolio->id)
            ->where(fn ($q) => $q->where('published_at', '<', $portfolio->published_at)
                ->orWhere(fn ($q) => $q->where('published_at', $portfolio->published_at)->where('id', '<', $portfolio->id)))
            ->sorted('newest')
            ->first()
            ?? Portfolio::query()->whereKeyNot($portfolio->id)->sorted('newest')->first();

        // Nomor urut karya (berdasarkan urutan terbaru).
        $number = Portfolio::query()->where('published_at', '>', $portfolio->published_at)->count() + 1;

        return view('portfolio.show', ['project' => $portfolio, 'next' => $next, 'number' => $number]);
    }
}
