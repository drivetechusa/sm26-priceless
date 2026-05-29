<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PruneReportPdfs extends Command
{
    protected $signature = 'reports:prune {--hours=4 : Delete files older than this many hours}';

    protected $description = 'Delete temporary report PDFs older than the given age';

    public function handle(): int
    {
        $dir = storage_path('app/tmp');

        if (! is_dir($dir)) {
            return 0;
        }

        $cutoff = now()->subHours((int) $this->option('hours'))->getTimestamp();
        $deleted = 0;

        foreach (glob($dir.'/*.pdf') ?: [] as $file) {
            if (filemtime($file) < $cutoff) {
                @unlink($file);
                $deleted++;
            }
        }

        $this->info("Deleted {$deleted} temporary report PDF(s).");

        return 0;
    }
}
