<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class TaskAssigned extends Notification
{
    use Queueable;

    protected $task;

    public function __construct($task)
    {
        $this->task = $task;
    }

    public function via($notifiable)
    {
        return ['database']; // database me store hogi
    }

    public function toDatabase($notifiable)
    {


        return [
            'task_id' => $this->task->id,
            'task_title'=>$this->task->title,
            'task_name' => 'assigned you task '. $this->task->title,
            'user_name' => auth()->user()->name,
            'status' => $this->task->status,
            'message' => $this->task->description,
            'updated_by' => auth()->user()->name,
        ];
    }
}