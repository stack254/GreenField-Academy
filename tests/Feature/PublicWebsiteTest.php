<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\SchoolSetting;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['/'])] #[TestWith(['/about'])] #[TestWith(['/academics'])] #[TestWith(['/academics/pre-primary'])] #[TestWith(['/academics/primary'])] #[TestWith(['/academics/junior'])] #[TestWith(['/academics/senior'])] #[TestWith(['/school-life'])] #[TestWith(['/admissions'])] #[TestWith(['/contact'])] #[TestWith(['/privacy'])] #[TestWith(['/news'])]
    public function test_public_page_renders_school_identity(string $path): void
    {
        $this->get($path)->assertOk()->assertSee('GreenField Academy')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_only_published_notices_are_visible(): void
    {
        $this->freezeTime();
        $published = Announcement::factory()->published()->create(['title' => 'Parent information evening']);
        $draft = Announcement::factory()->create(['title' => 'Unpublished draft']);
        $future = Announcement::factory()->create(['title' => 'Future notice', 'published_at' => now()->addDay()]);
        $this->get('/news')->assertSee($published->title)->assertDontSee($draft->title)->assertDontSee($future->title);
        $this->get('/news/'.$draft->id)->assertNotFound();
        $this->get('/news/'.$future->id)->assertNotFound();
        $this->get('/news/'.$published->id)->assertSee($published->body);
    }

    public function test_disabled_levels_are_hidden_and_unavailable(): void
    {
        SchoolSetting::create(['key' => 'website', 'value' => ['enabled_grades' => ['Grade 1']]]);
        $this->get('/academics')->assertDontSee('Little discoveries.')->assertDontSee('href="'.route('academics.level', 'senior').'"', false);
        $this->get('/academics/senior')->assertNotFound();
        $this->get('/academics/primary')->assertOk();
    }

    public function test_public_content_is_escaped(): void
    {
        $notice = Announcement::factory()->published()->create(['title' => '<script>alert(1)</script>', 'body' => '<img src=x onerror=alert(1)>']);
        $this->get('/news/'.$notice->id)->assertSee($notice->title)->assertSee($notice->body)->assertDontSee($notice->body, false)->assertDontSee($notice->title, false);
    }

    public function test_unknown_pages_and_levels_return_not_found(): void
    {
        $this->get('/missing')->assertNotFound();
        $this->get('/academics/college')->assertNotFound();
    }
}
