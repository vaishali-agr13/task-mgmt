<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Notifications\TaskNotification;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function myTasks()
    {
        $tasks = Task::where('assigned_to',auth()->id())->get();

        return view('user.tasks',compact('tasks'));
    }


   public function updateStatus(Request $request,$id)
    {
        $task = Task::findOrFail($id);

        $task->status = $request->status;

        $task->save();

        // admin ko notification bhejna
        $admins = User::role('admin')->get();

        foreach($admins as $admin)
        {
            $admin->notify(new TaskNotification($task));
        }

        return back()->with('success','Status Updated');
    }
    
    public function store(Request $request)
    {
        Task::create([
            'project_id'=>$request->project_id,
            'assigned_to'=>$request->assigned_to,
            'title'=>$request->title,
            'description'=>$request->description
        ]);

        return back();
    }
}
