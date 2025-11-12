<?php

namespace App\Listeners;

use App\Events\ModelUpdated;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogModelUpdated
{
    public function handle(ModelUpdated $event)
    {
        if ($event->model instanceof AuditLog) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'event' => 'updated',
            'model' => get_class($event->model),
            'model_id' => $event->model->id ?? null,
            'changes' => json_encode($event->model->getChanges(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        ]);

        Log::channel('audit')->info(json_encode([
            'user_id' => Auth::check() ? Auth::id() : null,
            'event' => 'updated',
            'model' => get_class($event->model),
            'model_id' => $event->model->id ?? null,
            'changes' => $event->model->getChanges(),
            'timestamp' => now(),
        ]));
    }
}
