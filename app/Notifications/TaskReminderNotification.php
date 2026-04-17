<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TaskReminderNotification extends Notification
{
    public function __construct(
        public readonly Task   $task,
        public readonly string $type  // '48h' | '7d'
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $label = $this->type === '48h' ? '48 hours' : '7 days';

        return (new MailMessage)
            ->subject("Task Reminder: \"{$this->task->title}\" still pending")
            ->greeting("Hello {$notifiable->name},")
            ->line("A task assigned to you has been open for **{$label}**.")
            ->line("**Task:** {$this->task->title}")
            ->line("**Priority:** {$this->task->priority}")
            ->when($this->task->due_date, fn ($m) =>
                $m->line("**Due:** {$this->task->due_date->format('M d, Y')}")
            )
            ->action('View Task', url("/tasks/{$this->task->id}"))
            ->line('Please complete or update this task.');
    }
}