<?php

namespace App\Observers;

use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

class AuditTrailObserver
{
    /**
     * Handle the Model "created" event.
     */
    public function created(Model $model): void
    {
        ActivityLogger::logModelChange('CREATE', $model, null, $model->getAttributes());
    }

    /**
     * Handle the Model "updated" event.
     */
    public function updated(Model $model): void
    {
        $dirty = $model->getDirty();
        if (empty($dirty)) {
            return;
        }

        $oldValues = [];
        $newValues = [];

        foreach ($dirty as $key => $newValue) {
            $oldValues[$key] = $model->getOriginal($key);
            $newValues[$key] = $newValue;
        }

        ActivityLogger::logModelChange('UPDATE', $model, $oldValues, $newValues);
    }

    /**
     * Handle the Model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
            return; // Handled by forceDeleted()
        }

        ActivityLogger::logModelChange('DELETE', $model, $model->getOriginal(), null);
    }

    /**
     * Handle the Model "restored" event (SoftDeletes).
     */
    public function restored(Model $model): void
    {
        ActivityLogger::logModelChange('RESTORE', $model, null, $model->getAttributes());
    }

    /**
     * Handle the Model "forceDeleted" event (SoftDeletes).
     */
    public function forceDeleted(Model $model): void
    {
        ActivityLogger::logModelChange('FORCE_DELETE', $model, $model->getOriginal(), null);
    }
}
