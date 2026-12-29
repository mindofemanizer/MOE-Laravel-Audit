<?php

declare(strict_types=1);

namespace Moe\Audit\Console;

use Illuminate\Console\Command;
use Moe\Audit\AuditLogger;

class PruneAuditLogsCommand extends Command
{
    protected $signature = 'audit:prune {--days= : Hapus log yang lebih lama dari N hari}';

    protected $description = 'Prune old activity log records';

    public function handle(AuditLogger $logger): int
    {
        $daysOption = $this->option('days');
        $days = $daysOption !== null ? (int) $daysOption : null;
        $deleted = $logger->prune($days);

        $this->info("Pruned {$deleted} audit log record(s).");

        return self::SUCCESS;
    }
}
