<?php

declare(strict_types=1);

namespace Moe\Audit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Moe\Audit\Models\ActivityLog;

class AuditLogger
{
    /**
     * @param array<string, mixed>|null $oldValues
     * @param array<string, mixed>|null $newValues
     */
    public function log(
        string $action,
        ?string $module = null,
        ?string $description = null,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        int|string|null $userId = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): ActivityLog {
        $modelClass = config('moe-audit.model', ActivityLog::class);
        $resolvedUserId = $userId ?? Auth::id();
        $request = app()->bound('request') ? app('request') : null;

        /** @var ActivityLog $entry */
        $entry = $modelClass::query()->create([
            'user_id' => $resolvedUserId !== null ? (string) $resolvedUserId : null,
            'action' => $action,
            'module' => $module,
            'model_type' => $model?->getMorphClass(),
            'model_id' => $model !== null ? (string) $model->getKey() : null,
            'description' => $description,
            'old_values' => $oldValues !== null ? $this->redact($oldValues) : null,
            'new_values' => $newValues !== null ? $this->redact($newValues) : null,
            'ip_address' => $ipAddress ?? ($request?->ip()),
            'user_agent' => $userAgent ?? ($request?->userAgent()),
        ]);

        return $entry;
    }

    public function prune(?int $days = null): int
    {
        $retention = $days ?? (int) config('moe-audit.retention_days', 90);
        $modelClass = config('moe-audit.model', ActivityLog::class);

        return (int) $modelClass::query()
            ->where('created_at', '<', now()->subDays($retention))
            ->delete();
    }

    /**
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    private function redact(array $attributes): array
    {
        /** @var list<string> $hidden */
        $hidden = config('moe-audit.hidden_attributes', []);

        foreach ($hidden as $key) {
            if (array_key_exists($key, $attributes)) {
                $attributes[$key] = '[REDACTED]';
            }
        }

        return $attributes;
    }
}
