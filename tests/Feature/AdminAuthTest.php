<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Halaman admin hanya bisa dibuka setelah login.
 */
class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_admin_route_requires_login(): void
    {
        $adminRoutes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

        $this->assertNotEmpty($adminRoutes);

        foreach ($adminRoutes as $route) {
            $this->assertContains('auth', $route->gatherMiddleware(), "Route {$route->uri()} tidak dilindungi login.");
        }

        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/portfolios/1/edit')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    public function test_guest_cannot_change_data(): void
    {
        $portfolio = Portfolio::query()->firstOrFail();

        $this->delete("/admin/portfolios/{$portfolio->id}")->assertRedirect('/login');
        $this->delete('/admin/portfolios/bulk', ['all' => 1])->assertRedirect('/login');

        $this->assertModelExists($portfolio);
        $this->assertSame(18, Portfolio::query()->count());
    }

    public function test_wrong_password_is_rejected_and_login_is_not_remembered(): void
    {
        $user = User::query()->firstOrFail();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah-total'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => '1']);
        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
        // Tidak ada cookie "ingat saya" walaupun dikirim remember=1.
        $this->assertNull($user->fresh()->remember_token);
        $this->assertEmpty(array_filter($response->headers->getCookies(), fn ($c) => str_starts_with($c->getName(), 'remember_')));
    }

    public function test_admin_pages_are_not_cached_and_logout_locks_again(): void
    {
        $this->actingAs(User::query()->firstOrFail());

        $this->get('/admin')->assertOk()->assertHeader('Cache-Control', 'no-store, private');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_change_password(): void
    {
        $user = User::query()->firstOrFail();
        $this->actingAs($user);

        $this->put('/admin/password', [
            'current_password' => 'keliru', 'password' => 'RahasiaBaru123', 'password_confirmation' => 'RahasiaBaru123',
        ])->assertSessionHasErrors('current_password');

        $this->put('/admin/password', [
            'current_password' => 'password', 'password' => 'RahasiaBaru123', 'password_confirmation' => 'RahasiaBaru123',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertTrue(Hash::check('RahasiaBaru123', $user->fresh()->password));
    }
}
