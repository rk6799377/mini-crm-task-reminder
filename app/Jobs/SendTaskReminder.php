<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskReminder implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 60;

    public function __construct(
        public readonly Task   $task,
        public readonly string $type  // '48h' | '7d'
    ) {}

    public function handle(): void
{
    $task = $this->task->fresh();

    \Log::info("JOB START", [
        'task_id'         => $task?->id,
        'is_completed'    => $task?->is_completed,
        'reminded_at_48h' => $task?->reminded_at_48h,
        'has_user'        => $task?->user ? $task->user->email : 'NULL',
    ]);

    if (!$task || $task->is_completed) {
        \Log::warning("EARLY RETURN — task null or completed");
        return;
    }

    $field = $this->type === '48h' ? 'reminded_at_48h' : 'reminded_at_7d';

    if (!is_null($task->{$field})) {
        \Log::warning("EARLY RETURN — already reminded", ['field' => $field]);
        return;
    }

    \Log::info("SENDING notification to: " . $task->user?->email);
    $task->user?->notify(new TaskReminderNotification($task, $this->type));

    $task->update([$field => now()]);
    \Log::info("DONE — timestamp updated", [$field => $task->{$field}]);
}

    public function failed(\Throwable $e): void
    {
        \Log::error("TaskReminder [{$this->type}] failed for task #{$this->task->id}: {$e->getMessage()}");
    }
}