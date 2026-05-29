<?php

namespace App\Console\Commands;

use App\Enums\StudentStatus;
use App\Enums\StudentTypes;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class IdentifyLegacyTypes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:identify-legacy-types';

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
        $legacyTypes = DB::table('students')
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get()
            ->filter(function ($row) {
                return StudentTypes::tryFrom($row->type) === null;
            });

        $this->table(['Type', 'Count'], $legacyTypes->map(fn($r) => [$r->type, $r->count]));
    }
}
