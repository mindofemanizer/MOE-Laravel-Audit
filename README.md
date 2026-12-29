# MOE Laravel Audit

Package **audit & activity log** reusable untuk Laravel dalam ekosistem **MOE**. Mencatat aktivitas user, perubahan data (`old_values` / `new_values`), modul, alamat IP, dan user agent — lengkap dengan trait model dan perintah pembersihan log lama.

## Persyaratan

- PHP `^8.3`
- Laravel `11` / `12` / `13` (`illuminate/*`)

## Instalasi

Tambahkan repository VCS di `composer.json` aplikasi kamu:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/mindofemanizer/MOE-Laravel-Audit.git"
        }
    ]
}
```

Install package, publish konfigurasi & migrasi, lalu jalankan migrasi:

```bash
composer require moe/laravel-audit:^1.0
php artisan vendor:publish --provider="Moe\Audit\AuditServiceProvider" --tag=moe-audit-config
php artisan vendor:publish --provider="Moe\Audit\AuditServiceProvider" --tag=moe-audit-migrations
php artisan migrate
```

## Yang Termasuk

| Komponen | Keterangan |
|---|---|
| `ActivityLog` (model) | Penyimpanan log aktivitas (`user_id`, `action`, `module`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`) |
| `AuditLogger` & facade `Audit` | API terpusat untuk mencatat aktivitas manual maupun dari event/service |
| `LogsActivity` (trait) | Otomatis mencatat `created`, `updated`, dan `deleted` pada model Eloquent |
| `audit:prune` (command) | Menghapus log lebih lama dari batas retensi hari |

## Cara Pakai

### 1. Catat manual lewat facade

```php
use Moe\Audit\Facades\Audit;

Audit::log(
    action: 'approved',
    module: 'orders',
    description: 'Order disetujui admin',
    model: $order,
    oldValues: ['status' => 'pending'],
    newValues: ['status' => 'approved'],
);
```

### 2. Otomatis lewat trait di model

```php
use Moe\Audit\Concerns\LogsActivity;

class Invoice extends Model
{
    use LogsActivity;
}
```

### 3. Bersihkan log lama

```bash
php artisan audit:prune --days=90
```

## Pengujian & Analisis Statis

```bash
composer test
composer analyse
```

## Lisensi

MIT — dibuat oleh **MindOfEmanizer**.
