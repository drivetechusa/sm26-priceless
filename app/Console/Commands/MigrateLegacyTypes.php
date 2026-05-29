<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateLegacyTypes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-legacy-types';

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
            'Teen A' => 'Course A',
            'Teen B' => 'Course B',
            'Teen C' => 'Course C',
            'les x les' => 'LXL',
            'in-car' => 'LXL',
            'incar' => 'LXL',
            '4pt' => 'Point Reduction',
            'Beginner A' => 'Course A',
            'LXL' => 'LxL',
            'HND Hand' => 'LADS Hand',
            'teen' => 'Course A',
            'Teen' => 'Course A',
            'TEEN' => 'Course A'

            // ... other mappings
        ];

        foreach ($mappings as $old => $new) {
            $count = DB::table('students')
                ->where('type', $old)
                ->update(['type' => $new]);

            $this->info("Migrated {$count} records from '{$old}' to '{$new}'");
        }
    }
}
