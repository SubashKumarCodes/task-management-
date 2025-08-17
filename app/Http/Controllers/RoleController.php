<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        // dd($roles);
        return view('pages.role.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function assignPermission($roleId){
        $role = Role::find($roleId);
        $permissions = Permission::all();

        return view('pages.role.assign-permission',compact('role','permissions'));
    }

    public function submitAssignPermission(Request $request, $roleId){
        $role = Role::find($roleId);

        if ($request->filled('permission')) {
            $role->syncPermissions(array_keys($request->permission));
            return redirect()->route('role.index')->with('success','Permission assigned successfully');
        } else {
            return redirect()->back()->with('error','Please select at least one permission');
        }
        
    }

    // public function submitAssignPermission(Request $request, $roleId)
    // {
    //     $role = Role::find($roleId);

    //     if ($request->filled('permission')) {
    //         $role->syncPermissions(array_keys($request->permission));
    //         return redirect()->route('role.index')->with('success', 'Permissions assigned successfully');
    //     } else {
    //         return redirect()->back()->with('error', 'Please select at least one permission');
    //     }
    // }
}
