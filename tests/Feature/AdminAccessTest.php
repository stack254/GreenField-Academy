<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['/admin'])] #[TestWith(['/admin/enquiries'])] #[TestWith(['/admin/settings'])] #[TestWith(['/admin/announcements'])]
    public function test_guests_cannot_read_staff_pages(string $path): void
    {
        $this->get($path)->assertRedirect(route('admin.login'));
    }

    #[TestWith([false, true, false])] #[TestWith([true, false, false])] #[TestWith([true, true, true])]
    public function test_school_permission_requires_active_admin(bool $admin, bool $active, bool $allowed): void
    {
        $user = User::factory()->create(['is_admin' => $admin, 'is_active' => $active]);
        $this->assertSame($allowed, Gate::forUser($user)->allows('manage-school'));
    }

    public function test_non_admin_cannot_read_or_modify_school(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->put('/admin/settings', config('school.defaults'))->assertForbidden();
        $this->post('/admin/announcements', ['title' => 'Not allowed', 'body' => 'Not allowed'])->assertForbidden();
        $this->assertDatabaseCount('announcements', 0);
        $this->assertDatabaseCount('school_settings', 0);
    }

    public function test_active_admin_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->admin()->create();
        $this->post('/admin/login', ['email' => strtoupper($user->email), 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    #[TestWith([false, true])] #[TestWith([true, false])]
    public function test_non_admin_or_inactive_account_cannot_sign_in(bool $admin, bool $active): void
    {
        $user = User::factory()->create(['is_admin' => $admin, 'is_active' => $active]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors(['email' => 'The sign-in details could not be verified.']);
        $this->assertGuest();
    }

    public function test_invalid_password_is_rejected_and_attempts_are_limited(): void
    {
        $user = User::factory()->admin()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
        }
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'incorrect'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_disabling_admin_blocks_an_existing_session(): void
    {
        $user = User::factory()->admin()->create();
        $this->actingAs($user);
        $user->is_active = false;
        $user->save();
        $this->get('/admin')->assertForbidden();
    }
}
