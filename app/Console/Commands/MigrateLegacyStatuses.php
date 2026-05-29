<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateLegacyStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-legacy-statuses';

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
        $mappings = [
            'DIP Completed' => 'Complete',
            'LADS 4pt / Mature' => 'No Longer Used',
            'SEE REMARKS' => 'No Longer Used',
            'InquiredNo Longer Used' => 'No Longer Used',
            'InquiredComplete' => 'Inquired',


            // ... other mappings
        ];

        foreach ($mappings as $old => $new) {
            $count = DB::table('students')
                ->where('status', $old)
                ->update(['status' => $new]);

            $this->info("Migrated {$count} records from '{$old}' to '{$new}'");
        }
    }
}
