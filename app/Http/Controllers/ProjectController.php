<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    public function index(){
        return view ('pages.project.index' );
    }

    public function datasource(Request $request){
             
        $queryProject = Project::query();

        return DataTables::eloquent($queryProject)
        ->addColumn('actions',function($record){
            // return '<span class="bg-success">done</span>';
            return view('pages.project.action_button',compact('record'));
        })
        ->escapeColumns(['actions'])
        ->rawColumns(['actions'])
        ->make(true);
    }

    public function create(){
        return view ('pages.project.create');
    }

    public function destroy($id){
        $project = Project::find($id);

        $project->delete();

        return response()->json(['success' => true]);
    }

    public function edit($id){
        $project = Project::find($id);

        return view('pages.project.edit', compact('project'));
    }

    public function store(Request $request){
        $request->validate([
            'project_name'=>'required',
            'start_date'=>'required|date',
            'end_date'=>'required|date|after:start_date',
            'priority'=>'required'
        ]);

        $project= new Project();

        $project->project_name = $request->project_name;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->priority = $request->priority;
        $project->description = $request->description;

        $project->save();

        return redirect()->to('/project')->with('message','Project is Created Successfully');
    }

    public function update(Request $request,$id){
        $request->validate([
            'project_name'=>'required',
            'start_date'=>'required|date',
            'end_date'=>'required|date|after:start_date',
            'priority'=>'required'
        ]);

        $project=Project::find($id);

        $project->project_name = $request->project_name;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->priority = $request->priority;
        $project->description = $request->description;

        $project->save();

        return redirect()->to('/project')->with('message','Project is updaataed Successfully');


    }

    public function show($projectId){
        $project = Project::findOrFail($projectId);
        return view('pages.project.show', compact('project'));
    }

    public function assignTaskView($projectId){
        $project = Project::find($projectId);
        
        $userOptions = User::where('id','!=',auth()->user()->id)->pluck('name','id')->toArray();
        
        return view('pages.project.assign-task',compact('project','userOptions'));

    }

    public function assignTask(Request $request,$id){
        $request->validate([
            'title'=>'required|max:255',
            'priority'=>'required',
            'assigned_to'=> 'required|array'
        ]);

        
        $project_id = $id;
        $assigned_by = auth()->user()->id;

        DB::beginTransaction();
        
        try{

            $existingTask = Task::where('project_id',$project_id)->whereIn('assigned_to',$request->assigned_to)->count();

            if($existingTask > 0){
                throw new \Exception('One or more tasks are already assigned to the selected user for.' . implode (',',$request->assigned_to));
            }
            for($i = 0; $i < count($request->assigned_to); $i++){
                $task = new Task;
                $task->title = $request->title;
                $task->priority = $request->priority;
                $task->description = $request->description;
                $task->assigned_by = $assigned_by;
                $task->assigned_to = $request->assigned_to[$i];
                $task->project_id = $project_id;
                $task->save();
            }
            
            DB::commit();

            return redirect()->back()->with('success','Task is Assigned Successfully');
        }catch(\Exception $e){
            DB::rollBack();

            return redirect()->back()->with('error',$e->getMessage());
        }
    }
}
