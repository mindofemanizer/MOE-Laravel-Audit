<?php

declare(strict_types=1);

namespace Moe\Audit\Facades;

use Illuminate\Support\Facades\Facade;
use Moe\Audit\AuditLogger;

/**
 * @method static \Moe\Audit\Models\ActivityLog log(string $action, ?string $module = null, ?string $description = null, ?\Illuminate\Database\Eloquent\Model $model = null, ?array $oldValues = null, ?array $newValues = null, int|string|null $userId = null, ?string $ipAddress = null, ?string $userAgent = null)
 * @method static int prune(?int $days = null)
 *
 * @see AuditLogger
 */
class Audit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AuditLogger::class;
    }
}
