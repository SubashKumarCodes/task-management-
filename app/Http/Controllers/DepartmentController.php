<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.department.index');
    }

    public function datasource(Request $request){
             
        $queryProject = Department::query();

        return DataTables::eloquent($queryProject)
        ->addColumn('actions',function($record){
            // return '<span class="bg-success">done</span>';
            return view('pages.department.action_button',compact('record'));
        })
        ->escapeColumns(['actions'])
        ->rawColumns(['actions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.department.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required'
        ]);

        $department= new Department();

        $department->department_name = $request->department_name;

        $department->save();

        return redirect()->to('/department')->with('message','Department is Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $department = Department::find($id);
        
        return view('pages.department.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'department_name' => 'required'
        ]);

        $department= Department::find($id);

        $department->department_name = $request->department_name;

        $department->save();

        return redirect()->to('/department')->with('message','Department is Updated Successfully');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $department = Department::find($id);

        $department->delete();

        return response()->json(['success'=>true]);
    }
}
