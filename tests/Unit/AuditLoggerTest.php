<?php

declare(strict_types=1);

use Moe\Audit\Facades\Audit;
use Moe\Audit\Models\ActivityLog;

it('logs an activity entry and redacts sensitive fields', function () {
    $entry = Audit::log(
        action: 'updated',
        module: 'users',
        description: 'Updated profile',
        oldValues: ['name' => 'Old', 'password' => 'secret1'],
        newValues: ['name' => 'New', 'password' => 'secret2'],
        userId: 42,
    );

    expect($entry)->toBeInstanceOf(ActivityLog::class)
        ->and($entry->action)->toBe('updated')
        ->and($entry->module)->toBe('users')
        ->and($entry->user_id)->toBe('42')
        ->and($entry->old_values['password'])->toBe('[REDACTED]')
        ->and($entry->new_values['password'])->toBe('[REDACTED]');
});

it('filters logs by module, user, and action', function () {
    Audit::log(action: 'created', module: 'orders', userId: 1);
    Audit::log(action: 'deleted', module: 'users', userId: 2);

    expect(ActivityLog::query()->forModule('orders')->count())->toBe(1)
        ->and(ActivityLog::query()->forUser(2)->count())->toBe(1)
        ->and(ActivityLog::query()->forAction('created')->count())->toBe(1);
});

it('prunes old activity logs', function () {
    $old = Audit::log(action: 'old', module: 'sys');
    ActivityLog::query()->whereKey($old->getKey())->update(['created_at' => now()->subDays(120)]);
    Audit::log(action: 'new', module: 'sys');

    expect(Audit::prune(90))->toBe(1)
        ->and(ActivityLog::query()->count())->toBe(1);
});
