<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::resource('department',DepartmentController::class);
Route::post('department/datasource',[DepartmentController::class,'datasource'])->name('department.datasource');

Route::resource('user',UserController::class);
Route::post('user/datasource',[UserController::class,'datasource'])->name('user.datasource');


Route::resource('project',ProjectController::class);
Route::post('project/datasource',[ProjectController::class,'datasource'])->name('project.datasource');


Route::get('project/assign-task/{id}',[ProjectController::class,'assignTaskView'])->name('project.assign-task');
Route::post('project/assign-task/{id}',[ProjectController::class,'assignTask']);


Route::post('assigned-task/datasource/{id}',[TaskController::class,'assignedTaskDatasource'])->name('assigned-task.datasource');

Route::get('my-task',[TaskController::class,'myTaskIndex'])->name('my-task.index');

Route::resource('role',RoleController::class);

Route::get('role/assign-permission/{roleId}',[RoleController::class,'assignPermission'])->name('role.assign-permission');

Route::post('role/assign-permission/{roleId}',[RoleController::class,'submitAssignPermission']);
