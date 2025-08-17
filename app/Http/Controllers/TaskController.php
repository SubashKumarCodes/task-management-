<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    

    public function assignedTaskDatasource(Request $request){
             
        $task = Task::query();

        return DataTables::eloquent($task)
        
        ->editColumn('assigned_to',function($record){
            return $record->assignedTo->name;
        })
        ->editColumn('assigned_by',function($record){
            return $record->assignedBy->name;
        })
        ->escapeColumns(['status'])
        ->rawColumns(['status'])
        ->make(true);
    }

    public function myTaskIndex(){
        $userId = auth()->user()->id;

        $tasks = Task::where('assigned_to',$userId)->get();

        return view('pages.my-task.index',compact('tasks'));
    }
}
