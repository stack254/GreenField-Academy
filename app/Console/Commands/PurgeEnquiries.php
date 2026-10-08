<?php

namespace App\Console\Commands;

use App\Models\AdmissionEnquiry;
use Illuminate\Console\Command;

class PurgeEnquiries extends Command
{
    protected $signature = 'school:purge-enquiries {--force : Permanently delete expired closed enquiries; otherwise show a count only}';

    protected $description = 'Apply the configured retention period to closed enquiries';

    public function handle(): int
    {
        $days = config('school.retention_days');
        if ($days < 30 || $days > 3650) {
            $this->error('Retention must be between 30 and 3650 days.');

            return self::FAILURE;
        }
        $query = AdmissionEnquiry::where('status', 'closed')->where('updated_at', '<', now()->subDays($days));
        $count = $this->option('force') ? $query->delete() : $query->count();
        $this->info($count.($this->option('force') ? ' expired closed enquiries deleted.' : ' expired closed enquiries eligible. Use --force to delete.'));

        return self::SUCCESS;
    }
}
