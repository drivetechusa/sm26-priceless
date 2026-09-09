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
    protected $description = 'Migrate legacy student type strings to current StudentTypes enum values';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mappings = [
            'Teen A' => 'Beginner Basic',
            'Teen B' => 'Beginner Plus',
            'Teen C' => 'Beginner Premium',
            'Beginner A' => 'Beginner Basic',
            'teen' => 'Beginner Basic',
            'Teen' => 'Beginner Basic',
            'TEEN' => 'Beginner Basic',
            'les x les' => 'LxL',
            'LXL' => 'LxL',
            'in-car' => 'In-Car',
            'incar' => 'In-Car',
            '4pt' => 'Point Reduction',
            'HND Hand' => 'LADS Hand',
        ];

        foreach ($mappings as $old => $new) {
            $count = DB::table('students')
                ->where('type', $old)
                ->update(['type' => $new]);

            $this->info("Migrated {$count} records from '{$old}' to '{$new}'");
        }
    }
}
