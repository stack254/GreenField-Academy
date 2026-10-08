<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperationsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_retention_purges_only_expired_closed_enquiries_after_explicit_force(): void
    {
        $this->freezeTime();
        config(['school.retention_days' => 365]);
        $expired = AdmissionEnquiry::factory()->create(['status' => 'closed', 'updated_at' => now()->subDays(366)]);
        $open = AdmissionEnquiry::factory()->create(['updated_at' => now()->subDays(400)]);
        $recent = AdmissionEnquiry::factory()->create(['status' => 'closed']);
        $this->artisan('school:purge-enquiries')->assertExitCode(0);
        $this->assertModelExists($expired);
        $this->artisan('school:purge-enquiries --force')->assertExitCode(0);
        $this->assertModelMissing($expired);
        $this->assertModelExists($open);
        $this->assertModelExists($recent);
    }

    public function test_invalid_retention_does_not_delete_enquiries(): void
    {
        config(['school.retention_days' => -1]);
        $enquiry = AdmissionEnquiry::factory()->create(['status' => 'closed']);
        $this->artisan('school:purge-enquiries --force')->assertExitCode(1);
        $this->assertModelExists($enquiry);
    }

    public function test_production_check_fails_for_demo_defaults(): void
    {
        $this->artisan('school:check-production')->assertExitCode(1);
    }

    public function test_admin_creation_requires_strong_password_and_never_seeds_default_accounts(): void
    {
        $this->seed();
        $this->assertDatabaseCount('users', 0);
        $this->artisan('school:admin admin@example.test')->expectsQuestion('Password (at least 14 characters)', 'short')->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
        $this->artisan('school:admin admin@example.test')->expectsQuestion('Password (at least 14 characters)', 'a-long-test-password')->expectsQuestion('Confirm password', 'a-long-test-password')->assertExitCode(0);
        $user = User::sole();
        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check('a-long-test-password', $user->password));
        $this->artisan('school:admin admin@example.test')->assertExitCode(1);
    }

    public function test_production_responses_have_security_policy_and_staff_pages_are_not_cached(): void
    {
        $this->app['env'] = 'production';
        $response = $this->get('/admin/login');
        $response->assertOk()->assertHeader('X-Frame-Options', 'DENY');
        $this->assertStringContainsString("frame-ancestors 'none'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }
}
