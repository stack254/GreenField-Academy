<?php

namespace App\Console\Commands;

use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Console\Command;

class CheckProduction extends Command
{
    protected $signature = 'school:check-production';

    protected $description = 'Check application settings required before a production launch';

    public function handle(): int
    {
        $school = SchoolSetting::current();
        $checks = [
            'APP_ENV is production' => app()->isProduction(),
            'Debug output disabled' => ! config('app.debug'),
            'Template preview disabled' => ! config('school.demo'),
            'Application key configured' => filled(config('app.key')),
            'Canonical URL uses HTTPS' => str_starts_with(config('app.url'), 'https://'),
            'Secure session cookies enabled' => (bool) config('session.secure'),
            'Database sessions configured' => config('session.driver') === 'database',
            'Persistent rate-limit cache configured' => in_array(config('cache.default'), ['database', 'redis', 'file'], true),
            'Retention is between 30 and 3650 days' => config('school.retention_days') >= 30 && config('school.retention_days') <= 3650,
            'Public email configured' => filled($school['email']),
            'Phone configured' => filled($school['phone']),
            'Address configured' => filled($school['address']),
            'Privacy contact configured' => filled($school['privacy_contact']),
            'Day/boarding provision confirmed' => $school['boarding'] !== 'unconfirmed',
            'At least one grade enabled' => count(SchoolSetting::availableGrades()) > 0,
            'Active administrator exists' => User::where('is_admin', true)->where('is_active', true)->exists(),
            'Compiled frontend assets present' => is_file(public_path('build/manifest.json')),
        ];
        foreach ($checks as $label => $passed) {
            $this->line(($passed ? 'PASS ' : 'FAIL ').$label);
        }
        $this->line('Also verify TLS, backups and restore, scheduler execution, final content and privacy practices on the deployment host.');

        return in_array(false, $checks, true) ? self::FAILURE : self::SUCCESS;
    }
}
