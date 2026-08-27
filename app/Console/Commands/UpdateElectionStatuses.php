<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Election;

class UpdateElectionStatuses extends Command
{
    protected $signature = 'elections:update-statuses';

    protected $description = 'Automatically update election statuses based on their start and end times';

    public function handle()
    {
        $now = now();

        $activatedCount = Election::where('status', '!=', 'active')
            ->where('status', '!=', 'completed')
            ->where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->update(['status' => 'active']);

        $closedCount = Election::where('status', '!=', 'closed')
            ->where('status', '!=', 'completed')
            ->where('end_time', '<=', $now)
            ->update(['status' => 'closed']);

        $this->info("Successfully updated {$activatedCount} elections to active and {$closedCount} to closed.");
    }
}