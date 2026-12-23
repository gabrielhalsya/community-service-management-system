<?php

namespace App\Observers;

use App\Models\AuditEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'created', array_keys($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $fields = array_values(array_diff(array_keys($model->getChanges()), ['updated_at']));

        if ($fields !== []) {
            $this->record($model, 'updated', $fields);
        }
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'deleted', []);
    }

    public function restored(Model $model): void
    {
        $this->record($model, 'restored', []);
    }

    private function record(Model $model, string $event, array $fields): void
    {
        Cache::forget('dashboard.population-summary.v1');

        AuditEvent::query()->create([
            'actor_id' => Auth::id(),
            'event' => $event,
            'subject_type' => $model::class,
            'subject_id' => (string) $model->getKey(),
            'changed_fields' => array_values(array_unique($fields)),
            'request_id' => Request::header('X-Request-ID') ?: (string) Str::uuid(),
            'ip_address' => Request::ip(),
            'user_agent' => Str::limit((string) Request::userAgent(), 500, ''),
            'created_at' => now(),
        ]);
    }
}
