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

    public function test_seeder_fills_minimum_dummy_data(): void
    {
        $this->assertGreaterThanOrEqual(1, Technology::query()->count());
        $this->assertGreaterThanOrEqual(3, Category::query()->count());
        $this->assertGreaterThanOrEqual(15, Portfolio::query()->count());
        $this->assertGreaterThanOrEqual(25, Blog::query()->count());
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
        $this->get('/blog?page=2')->assertOk();

        $titles = Portfolio::query()->sorted('title_asc')->pluck('title');
        $this->assertSame($titles->sort(SORT_NATURAL | SORT_FLAG_CASE)->values()->first(), $titles->first());
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $category = Category::query()->has('blogs')->firstOrFail();

        $this->actingAs($this->admin())->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->assertModelExists($category);
    }

    public function test_visitor_can_comment(): void
    {
        $blog = Blog::query()->where('slug', 'ai-di-proses-kreatif')->firstOrFail();

        $this->post("/blog/{$blog->slug}/comments", ['name' => 'Budi', 'body' => 'Mantap artikelnya!'])->assertRedirect();
        $this->assertDatabaseHas('blog_comments', ['blog_id' => $blog->id, 'name' => 'Budi']);

        $this->post("/blog/{$blog->slug}/comments", ['name' => '', 'body' => ''])->assertSessionHasErrors(['name', 'body']);
    }
}
