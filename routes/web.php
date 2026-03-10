<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Admin\TaskController as AdminTaskController;;
use App\Http\Controllers\User\TaskController as UserTaskController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProjectController;


use App\Http\Controllers\User\DashboardController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register']);

Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);

Route::get('/logout',[AuthController::class,'logout']);


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');


Route::get('/user/tasks',[UserTaskController::class,'myTasks'])->middleware('auth')->name('user.tasks');

Route::post('/task/status/{id}',[UserTaskController::class,'updateStatus'])->middleware('auth');


Route::get('/user/dashboard',[DashboardController::class,'index'])->middleware('auth');


Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard')->middleware('auth');


Route::get('/admin/projects', [ProjectController::class, 'index'])->name('projects.index')->middleware('auth');
Route::post('/admin/projects', [ProjectController::class, 'store'])->name('projects.store')->middleware('auth');
Route::get('/admin/projects/create', [ProjectController::class, 'create'])->name('admin.projects.create');



Route::get('admin/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::put('admin/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('admin/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');



Route::get('/admin/tasks',[AdminTaskController::class,'myTasks'])->name('tasks.index')->middleware('auth');
Route::post('/admin/tasks/{id?}',[AdminTaskController::class,'storeOrUpdate'])->name('tasks.store')->middleware('auth');
Route::get('/admin/tasks/create',[AdminTaskController::class,'createOrEdit'])->name('tasks.create')->middleware('auth');
Route::get('/admin/tasks/edit/{id}', [AdminTaskController::class,'createOrEdit'])->name('tasks.edit')->middleware('auth');

Route::delete('admin/tasks/{id}', [AdminTaskController::class, 'destroy'])->name('tasks.delete')->middleware('auth');


Route::get('admin/notifications', [NotificationController::class,'index'])->name('admin.notifications')->middleware('auth');
Route::get('user/notifications', [NotificationController::class,'getUserNotification'])->name('user.notifications')->middleware('auth');