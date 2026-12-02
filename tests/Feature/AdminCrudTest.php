<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        return User::query()->firstOrFail();
    }

    public function test_seeder_fills_real_content_only(): void
    {
        // Seeder hanya berisi konten asli (tanpa data dummy Factory).
        $this->assertSame(18, Technology::query()->count());
        $this->assertGreaterThanOrEqual(3, Category::query()->count());
        $this->assertSame(6, Portfolio::query()->count());
        $this->assertSame(5, Blog::query()->count());
        $this->assertSame(0, Blog::query()->doesntHave('comments')->count());
        $this->assertSame(0, Portfolio::query()->doesntHave('technologies')->count());
    }

    public function test_admin_pages_require_login(): void
    {
        $this->get('/admin/portfolios')->assertRedirect('/login');
    }

    public function test_portfolio_crud_with_image_upload(): void
    {
        $tech = Technology::query()->first();

        // Tambah
        $this->actingAs($this->admin())->post('/admin/portfolios', [
            'title' => 'Proyek Uji', 'category' => 'web', 'summary' => 'Ringkas', 'description' => 'Isi',
            'published_at' => '2026-01-01', 'color' => 'blue', 'variant' => 'dots',
            'technologies' => [$tech->id], 'image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirect('/admin/portfolios')->assertSessionHas('success');

        $portfolio = Portfolio::query()->where('slug', 'proyek-uji')->firstOrFail();
        Storage::disk('public')->assertExists($portfolio->image);
        $this->get('/portfolio/proyek-uji')->assertOk()->assertSee('Proyek Uji');

        // Edit tanpa gambar baru → gambar lama tetap dipakai
        $oldImage = $portfolio->image;
        $this->put("/admin/portfolios/{$portfolio->id}", [
            'title' => 'Proyek Uji Edit', 'category' => 'web', 'summary' => 'Ringkas', 'description' => 'Isi',
            'published_at' => '2026-01-01', 'color' => 'blue', 'variant' => 'dots', 'technologies' => [$tech->id],
        ])->assertSessionHasNoErrors();
        $this->assertSame($oldImage, $portfolio->fresh()->image);

        // Hapus → file ikut terhapus
        $this->delete("/admin/portfolios/{$portfolio->id}")->assertRedirect();
        $this->assertModelMissing($portfolio);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_upload_rejects_non_image_and_large_file(): void
    {
        $this->actingAs($this->admin())->from('/admin/blogs/create')->post('/admin/blogs', [
            'title' => 'X', 'category_id' => Category::query()->value('id'), 'excerpt' => 'x',
            'content' => str_repeat('isi artikel ', 5), 'published_at' => '2026-01-01', 'variant' => 'dots',
            'cover_image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('cover_image')->assertRedirect('/admin/blogs/create');

        $this->post('/admin/blogs', [
            'title' => 'X', 'category_id' => Category::query()->value('id'), 'excerpt' => 'x',
            'content' => str_repeat('isi artikel ', 5), 'published_at' => '2026-01-01', 'variant' => 'dots',
            'cover_image' => UploadedFile::fake()->image('big.jpg')->size(6000),
        ])->assertSessionHasErrors('cover_image');
    }

    public function test_blog_slug_is_generated_from_title(): void
    {
        $this->actingAs($this->admin())->post('/admin/blogs', [
            'title' => 'Halo Dunia Desain', 'category_id' => Category::query()->value('id'), 'excerpt' => 'x',
            'content' => str_repeat('isi artikel ', 5), 'published_at' => '2026-01-01 10:00', 'variant' => 'dots',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('blogs', ['slug' => 'halo-dunia-desain']);
    }

    public function test_search_sort_and_pagination(): void
    {
        $this->get('/portfolio?q=Linkara')->assertOk()->assertSee('Linkara Brandketing')->assertDontSee('HappyFresh UI/UX');
        // Factory dipakai di test untuk membuat cukup banyak artikel agar ada halaman 2 (9 per halaman).
        $extra = Blog::factory()->count(10)->create(['published_at' => '2020-01-01']);
        $this->get('/blog?page=2')->assertOk()->assertSee($extra->first()->title);

        // Urutan A–Z harus kebalikan persis dari Z–A (tidak bergantung aturan huruf besar/kecil database).
        $asc = Portfolio::query()->sorted('title_asc')->pluck('title')->all();
        $desc = Portfolio::query()->sorted('title_desc')->pluck('title')->all();
        $this->assertSame($asc, array_reverse($desc));

        $newest = Portfolio::query()->sorted('newest')->first();
        $this->assertSame(substr((string) Portfolio::query()->max('published_at'), 0, 10), $newest->published_at->toDateString());
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $category = Category::query()->has('blogs')->firstOrFail();

        $this->actingAs($this->admin())->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->assertModelExists($category);
    }

    public function test_bulk_delete_selected_portfolios_removes_files(): void
    {
        $targets = Portfolio::query()->whereNotNull('image')->take(2)->get();
        $keep = Portfolio::query()->whereKeyNot($targets->modelKeys())->first();

        $this->actingAs($this->admin())->delete('/admin/portfolios/bulk', ['ids' => $targets->modelKeys()])
            ->assertRedirect('/admin/portfolios')->assertSessionHas('success', '2 portofolio berhasil dihapus.');

        foreach ($targets as $portfolio) {
            $this->assertModelMissing($portfolio);
            Storage::disk('public')->assertMissing($portfolio->image);
        }
        $this->assertModelExists($keep);
    }

    public function test_bulk_delete_all_only_hits_search_results(): void
    {
        Blog::factory()->count(3)->create(['title' => 'Belajar Tipografi Dasar']);
        $matching = Blog::query()->search('Tipografi')->count();
        $total = Blog::query()->count();

        $this->actingAs($this->admin())->delete('/admin/blogs/bulk', ['all' => 1, 'q' => 'Tipografi'])->assertRedirect();

        $this->assertSame(0, Blog::query()->search('Tipografi')->count());
        $this->assertSame($total - $matching, Blog::query()->count());
    }

    public function test_bulk_delete_skips_categories_in_use_and_requires_selection(): void
    {
        $used = Category::query()->has('blogs')->firstOrFail();
        $unused = Category::factory()->create();

        $this->actingAs($this->admin())->delete('/admin/categories/bulk', ['ids' => [$used->id, $unused->id]])
            ->assertSessionHas('success')->assertSessionHas('error');

        $this->assertModelExists($used);
        $this->assertModelMissing($unused);

        $this->delete('/admin/comments/bulk', [])->assertSessionHas('error', 'Pilih minimal satu data untuk dihapus.');
    }

    public function test_visitor_can_comment(): void
    {
        $blog = Blog::query()->where('slug', 'ai-di-proses-kreatif')->firstOrFail();

        $this->post("/blog/{$blog->slug}/comments", ['name' => 'Budi', 'body' => 'Mantap artikelnya!'])->assertRedirect();
        $this->assertDatabaseHas('blog_comments', ['blog_id' => $blog->id, 'name' => 'Budi']);

        $this->post("/blog/{$blog->slug}/comments", ['name' => '', 'body' => ''])->assertSessionHasErrors(['name', 'body']);
    }
}
