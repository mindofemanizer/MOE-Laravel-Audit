<?php

declare(strict_types=1);

namespace Moe\Audit\Concerns;

use Illuminate\Database\Eloquent\Model;
use Moe\Audit\Facades\Audit;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            Audit::log(
                action: 'created',
                module: $model->getTable(),
                model: $model,
                newValues: $model->getAttributes(),
            );
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if ($changes === []) {
                return;
            }

            $oldValues = array_intersect_key($model->getOriginal(), $changes);

            Audit::log(
                action: 'updated',
                module: $model->getTable(),
                model: $model,
                oldValues: $oldValues,
                newValues: $changes,
            );
        });

        static::deleted(function (Model $model): void {
            Audit::log(
                action: 'deleted',
                module: $model->getTable(),
                model: $model,
                oldValues: $model->getAttributes(),
            );
        });
    }
}
