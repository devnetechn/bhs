<?php

namespace App\Traits;

use App\Models\AuditLog;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            self::audit('created', $model);
        });

        static::updated(function ($model) {
            self::audit('updated', $model, $model->getOriginal(), $model->getAttributes());
        });

        static::deleted(function ($model) {
            self::audit('deleted', $model);
        });
    }

    protected static function audit(string $action, $model, ?array $oldValues = null, ?array $newValues = null): void
    {
        if (!auth()->check()) {
            return;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'old_values' => $action === 'updated' ? array_diff_assoc($oldValues ?? [], $newValues ?? []) : null,
            'new_values' => $action === 'updated' ? array_diff_assoc($newValues ?? [], $oldValues ?? []) : ($action === 'created' ? $model->getAttributes() : null),
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
