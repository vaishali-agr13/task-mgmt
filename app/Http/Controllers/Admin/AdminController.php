<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\Project;  // <- import Project model
use App\Models\Task; 



class AdminController extends Controller
{
    public function dashboard()
    {

        $totalProjects = Project::count();  // total projects
        $totalTasks = Task::count();        // total tasks

        return view('admin.dashboard', compact('totalProjects', 'totalTasks'));
    }
}
