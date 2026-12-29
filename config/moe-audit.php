<?php

declare(strict_types=1);

return [
    /*
    | Muat migrasi bawaan package otomatis (set false jika host app sudah punya tabel sendiri).
    */
    'load_migrations' => (bool) env('MOE_AUDIT_LOAD_MIGRATIONS', true),

    /*
    | Nama koneksi database untuk tabel activity_logs (null = default).
    */
    'connection' => env('MOE_AUDIT_CONNECTION'),

    /*
    | Nama tabel log aktivitas.
    */
    'table' => 'activity_logs',

    /*
    | Model ActivityLog yang dipakai (bisa diganti subclass host app).
    */
    'model' => \Moe\Audit\Models\ActivityLog::class,

    /*
    | Retensi default (hari) untuk perintah `php artisan audit:prune`.
    */
    'retention_days' => (int) env('MOE_AUDIT_RETENTION_DAYS', 90),

    /*
    | Field sensitif yang disamarkan otomatis saat mencatat diff.
    */
    'hidden_attributes' => [
        'password',
        'remember_token',
        'secret',
        'api_token',
    ],
];
