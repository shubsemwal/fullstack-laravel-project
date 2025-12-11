<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'created',
                'model_type' => get_class($model),
                'model_id' => $model->id,
            ]);
        });

        static::updated(function ($model) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'updated',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'changes' => json_encode($model->getChanges()),
            ]);
        });

        static::deleted(function ($model) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'deleted',
                'model_type' => get_class($model),
                'model_id' => $model->id,
            ]);
        });
    }
}
