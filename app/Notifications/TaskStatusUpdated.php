<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class TaskStatusUpdated extends Notification
{
    use Queueable;

    protected $task;
    public $user;


    public function __construct($task, $user)
    {
        $this->task = $task;
        $this->user = $user;
      
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {


         return [
            'task_id' => $this->task->id,
            'task_title'=>$this->task->title,
            'task_name' =>'Update task '. $this->task->title.' status as '.$this->task->status,
            'user_name' => auth()->user()->name,
            'status' => $this->task->status,
            'message' => $this->task->description,
            'updated_by' => auth()->user()->name,
        ];

       
    }
}