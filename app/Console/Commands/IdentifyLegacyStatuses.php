<?php

namespace App\Console\Commands;

use App\Enums\StudentStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class IdentifyLegacyStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:identify-legacy-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $legacyStatuses = DB::table('students')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->filter(function ($row) {
                return StudentStatus::tryFrom($row->status) === null;
            });

        $this->table(['Status', 'Count'], $legacyStatuses->map(fn($r) => [$r->status, $r->count]));
    }
}
