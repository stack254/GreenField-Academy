<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use App\Models\SchoolSetting;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdmissionsEnquiryTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_replace(['guardian_name' => 'Amina Example', 'email' => 'parent@example.test', 'phone' => '+254 712 345 678', 'grade' => 'PP1', 'entry_year' => now()->year + 1, 'term' => 1, 'message' => 'Please explain the admissions process.', 'consent' => '1'], $overrides);
    }

    public function test_parent_enquiry_is_saved_with_consent_and_private_reference(): void
    {
        $this->freezeTime();
        $response = $this->post('/admissions/enquiries', $this->payload(['status' => 'closed', 'staff_notes' => 'Forged note']));
        $response->assertRedirect(route('admissions.thanks'))->assertSessionHas('reference');
        $enquiry = AdmissionEnquiry::sole();
        $this->assertSame('new', $enquiry->status);
        $this->assertNull($enquiry->staff_notes);
        $this->assertSame('PP1', $enquiry->grade);
        $this->assertSame('2026-10-07', $enquiry->privacy_version);
        $this->assertSame(now()->toDateTimeString(), $enquiry->consented_at->toDateTimeString());
        $this->get('/admissions/thank-you')->assertSee($enquiry->reference)->assertDontSee($enquiry->email);
        $this->get('/news')->assertDontSee($enquiry->email);
    }

    public function test_empty_submission_is_rejected_without_creating_record(): void
    {
        $this->post('/admissions/enquiries', [])->assertSessionHasErrors(['guardian_name', 'email', 'phone', 'grade', 'entry_year', 'term', 'consent']);
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    #[TestWith(['email', 'invalid'])] #[TestWith(['phone', 'hello'])] #[TestWith(['grade', 'Form 1'])] #[TestWith(['term', 4])] #[TestWith(['entry_year', 2000])] #[TestWith(['website', 'https://spam.test'])]
    public function test_invalid_enquiry_fields_are_rejected(string $field, mixed $value): void
    {
        $this->post('/admissions/enquiries', $this->payload([$field => $value]))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    public function test_consent_is_required_with_clear_message(): void
    {
        $this->post('/admissions/enquiries', $this->payload(['consent' => '0']))->assertSessionHasErrors(['consent' => 'Please confirm that we may use these details to respond to your enquiry.']);
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    public function test_disabled_grade_cannot_receive_enquiries(): void
    {
        SchoolSetting::create(['key' => 'website', 'value' => ['enabled_grades' => ['Grade 1']]]);
        $this->post('/admissions/enquiries', $this->payload())->assertSessionHasErrors(['grade' => 'Please choose a grade currently offered by the school.']);
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    public function test_closed_enquiries_cannot_be_submitted(): void
    {
        config(['school.enquiries_enabled' => false]);
        $this->post('/admissions/enquiries', $this->payload())->assertForbidden();
        $this->get('/admissions')->assertSee('Online enquiries are currently closed.');
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    public function test_demo_deployment_does_not_accept_real_enquiries(): void
    {
        $this->app['env'] = 'production';
        config(['school.demo' => true]);
        $this->withSession(['_token' => 'test-csrf-token'])->post('/admissions/enquiries', $this->payload(['_token' => 'test-csrf-token']))->assertForbidden();
        $this->assertDatabaseCount('admission_enquiries', 0);
    }

    public function test_repeated_submission_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admissions/enquiries', $this->payload())->assertRedirect();
        }
        $this->post('/admissions/enquiries', $this->payload())->assertTooManyRequests();
        $this->assertDatabaseCount('admission_enquiries', 5);
    }
}
