<?php

namespace App\Console\Commands;

use App\Models\School;
use App\Models\Scopes\ExcludesSandboxScope;
use App\Models\Student;
use Illuminate\Console\Command;

class SandboxPurge extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sandbox:purge';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete sandbox student enrollments older than the retention window';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $sandboxId = School::sandboxId();

        if (! $sandboxId) {
            $this->info('No sandbox school configured; nothing to purge.');

            return self::SUCCESS;
        }

        $retentionDays = config('app.sandbox_retention_days', 7);

        $deleted = 0;

        Student::withoutGlobalScope(ExcludesSandboxScope::class)
            ->where('school_id', $sandboxId)
            ->where('created_at', '<', now()->subDays($retentionDays))
            ->each(function (Student $student) use (&$deleted) {
                $student->delete();
                $deleted++;
            });

        $this->info("Purged {$deleted} sandbox student(s) older than {$retentionDays} day(s).");

        return self::SUCCESS;
    }
}
