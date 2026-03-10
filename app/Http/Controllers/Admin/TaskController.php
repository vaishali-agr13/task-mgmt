<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Notifications\TaskAssigned;

use App\Models\User;

use App\Models\Project;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{


    public function __construct()
    {
        // $this->middleware('auth'); // Ensure logged-in
        // $this->middleware(function ($request, $next) {
        //     if (Auth::user()->role !== 'admin') {
        //         abort(403, 'Unauthorized'); // Only admin
        //     }
        //     return $next($request);
        // });
    }

    public function index()
    {
        $projects = Project::all();
        $users = User::role('user')->get();
        
        $tasks = Task::with('project','user')->get();

        return view('admin.tasks.index',compact('projects','users','tasks'));
    }

    public function createOrEdit($id = null)
    {
        $projects = Project::all();
        $users = User::role('user')->get();
        $tasks = $id ? Task::with('project', 'user')->findOrFail($id) : new Task();
        return view('admin.tasks.assign',compact('projects','users','tasks'));
    }


   
    public function storeOrUpdate(Request $request, $id = null)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($id) {
            $task = Task::findOrFail($id);
            $task->update($request->all());
            $message = "Task updated successfully";
        } else {
            $task = Task::create([
                            'project_id'=>$request->project_id,
                            'assigned_to'=>$request->assigned_to,
                            'title'=>$request->title,
                            'description'=>$request->description
            ]);
            $message = "Task created successfully";
        }
        

        $user = User::find($request->assigned_to); // user ko find karo
        if ($user) {
                $user->notify(new TaskAssigned($task)); // Notification bhejo
        }
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');

    }

    public function myTasks()
    {
        // $tasks = Task::where('assigned_to',auth()->id())->get();
        $tasks = Task::all();

        return view('admin.tasks.index',compact('tasks'));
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

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index
        ')->with('success', 'Task deleted successfully');
    }

    
}
