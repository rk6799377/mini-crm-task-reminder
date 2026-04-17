<?php

namespace App\Console\Commands;

use App\Jobs\SendTaskReminder;
use App\Models\Task;
use Illuminate\Console\Command;

class CheckPendingReminders extends Command
{
    protected $signature   = 'reminders:check';
    protected $description = 'Dispatch reminder jobs for incomplete tasks';

    public function handle(): void
    {
        $dispatched = ['48h' => 0, '7d' => 0];

        Task::query()
            ->where('is_completed', false)
            // FIX: pre-filter in SQL — skip rows that can never qualify
            ->where(function ($q) {
                $q->whereNull('reminded_at_48h')
                  ->orWhereNull('reminded_at_7d');
            })
            ->chunkById(100, function ($tasks) use (&$dispatched) {

                foreach ($tasks as $task) {

                    // FIX: use model helper methods (DRY, consistent logic)
                    // FIX: NO timestamp update here — job stamps after successful send
                    if ($task->needsReminder48h()) {
                        SendTaskReminder::dispatch($task, '48h')
                            ->onQueue('reminders');
                        $dispatched['48h']++;
                    }

                    if ($task->needsReminder7d()) {
                        SendTaskReminder::dispatch($task, '7d')
                            ->onQueue('reminders');
                        $dispatched['7d']++;
                    }
                }
            });

        $this->info("Dispatched: {$dispatched['48h']} × 48h, {$dispatched['7d']} × 7d reminders.");
    }
}