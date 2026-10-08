<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use App\Models\Announcement;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SchoolManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_update_settings_and_public_pages_reflect_them(): void
    {
        $data = array_replace(config('school.defaults'), ['name' => 'GreenField Test School', 'email' => 'office@example.test', 'enabled_grades' => ['PP1', 'Grade 1'], 'is_admin' => true]);
        $this->actingAs(User::factory()->admin()->create())->put('/admin/settings', $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/')->assertSee('GreenField Test School')->assertSee('office@example.test');
        $this->assertArrayNotHasKey('is_admin', SchoolSetting::current());
    }

    public function test_settings_reject_invalid_grades_and_contact_details(): void
    {
        $data = array_replace(config('school.defaults'), ['email' => 'invalid', 'enabled_grades' => ['Form 5'], 'boarding' => 'anything']);
        $this->actingAs(User::factory()->admin()->create())->put('/admin/settings', $data)->assertSessionHasErrors(['email', 'enabled_grades.0', 'boarding']);
        $this->assertDatabaseCount('school_settings', 0);
    }

    public function test_admin_can_save_draft_publish_edit_and_delete_notice(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->admin()->create())->post('/admin/announcements', ['title' => 'Family meeting', 'body' => 'Meet the school team.'])->assertRedirect(route('admin.announcements.index'));
        $notice = Announcement::sole();
        $this->assertNull($notice->published_at);
        $this->put('/admin/announcements/'.$notice->id, ['title' => 'Family meeting updated', 'body' => 'New meeting details.', 'published_at' => now()->format('Y-m-d H:i:s')])->assertRedirect();
        $this->get('/news/'.$notice->id)->assertSee('New meeting details.');
        $this->delete('/admin/announcements/'.$notice->id)->assertRedirect();
        $this->assertModelMissing($notice);
    }

    public function test_blank_notice_is_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create())->post('/admin/announcements', [])->assertSessionHasErrors(['title', 'body']);
        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_admin_can_filter_read_follow_up_and_delete_enquiry(): void
    {
        $enquiry = AdmissionEnquiry::factory()->create(['guardian_name' => 'Parent One']);
        $other = AdmissionEnquiry::factory()->create(['guardian_name' => 'Parent Two', 'status' => 'closed']);
        $this->actingAs(User::factory()->admin()->create())->get('/admin/enquiries?status=new')->assertSee('Parent One')->assertDontSee('Parent Two');
        $this->get('/admin/enquiries/'.$enquiry->id)->assertSee($enquiry->email);
        $this->put('/admin/enquiries/'.$enquiry->id, ['status' => 'contacted', 'staff_notes' => 'Called parent.', 'email' => 'tampered@example.test'])->assertRedirect();
        $this->assertDatabaseHas('admission_enquiries', ['id' => $enquiry->id, 'status' => 'contacted', 'staff_notes' => 'Called parent.', 'email' => $enquiry->email]);
        $this->delete('/admin/enquiries/'.$enquiry->id, ['confirm' => '1'])->assertRedirect(route('admin.enquiries.index'));
        $this->assertModelMissing($enquiry);
        $this->assertModelExists($other);
    }

    public function test_enquiry_deletion_requires_confirmation(): void
    {
        $enquiry = AdmissionEnquiry::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->delete('/admin/enquiries/'.$enquiry->id)->assertSessionHasErrors('confirm');
        $this->assertModelExists($enquiry);
    }

    public function test_admin_views_escape_parent_content(): void
    {
        $enquiry = AdmissionEnquiry::factory()->create(['guardian_name' => '<script>alert(1)</script>', 'message' => '<img src=x onerror=alert(1)>']);
        $this->actingAs(User::factory()->admin()->create())->get('/admin/enquiries/'.$enquiry->id)->assertSee($enquiry->guardian_name)->assertSee($enquiry->message)->assertDontSee($enquiry->message, false)->assertDontSee($enquiry->guardian_name, false);
    }
}
