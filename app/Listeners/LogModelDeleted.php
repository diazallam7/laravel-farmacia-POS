<?php

namespace App\Listeners;

use App\Events\ModelDeleted;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogModelDeleted
{
    public function handle(ModelDeleted $event)
    {
        if ($event->model instanceof AuditLog) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'event' => 'deleted',
            'model' => get_class($event->model),
            'model_id' => $event->model->id ?? null,
            'changes' => null,
        ]);

        Log::channel('audit')->info(json_encode([
            'user_id' => Auth::check() ? Auth::id() : null,
            'event' => 'deleted',
            'model' => get_class($event->model),
            'model_id' => $event->model->id ?? null,
            'changes' => null,
            'timestamp' => now(),
        ]));
    }
}
