<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
// use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $role = Role::create(['name' => 'Admin']);
        // $permission = Permission::create(['name' => 'User View']);

        $role = Role::firstOrCreate(['name' => 'Admin']);
        $permission = Permission::firstOrCreate(['name' => 'User View']);

        // $role->givePermissionTo($permission);
        $user = auth()->user();
        // $user->assignRole('Admin');

        if(!$user->can('User View')){
            return abort(403,'Permission Denied');
        }


        return view ('pages.user.index' );
        

        
    }

    public function datasource(Request $request){
             
        // $search = request()->value;
        $is_active = request()->is_active;
        $name = $request->name;
        $queryUser = User::query();

        if($name){
            $queryUser->where('name','LIKE','%'.$name.'%');
        }
        
        if($is_active !=''){
            $queryUser->where('is_active',$is_active);
        }
        
        return DataTables::eloquent($queryUser)
        ->editColumn('is_active',function($user){
            return $user->is_active ? "<span class='badge bg-success'>Active</span>" : "<span class= 'badge bg-danger'>Inactive</span>";
        })
        ->editColumn('department_id',function($records){
            return $records->department->department_name;
                    
        })
        ->addColumn('actions',function($record){
            // return '<span class="bg-success">done</span>';
            return view('pages.user.action_button',compact('record'));
        })
        ->escapeColumns(['actions'])
        ->rawColumns(['is_active'])
         ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('pages.project.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'is_active'=>'required'
            
        ]);

        $user=new User();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->is_active = $request->is_active;
        

        $user->save();

        return redirect()->to('/user')->with('message','User is updaataed Successfully');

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
        $user = User::find($id);

        return view('pages.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'name'=>'required',
        //     'email'=>"required|email|unique:users,email,$id",
        //     'is_active'=>'required'
            
        // ]);

        $rules = [
            'name'=>'required',
            'email'=>"required|email|unique:users,email,$id",
            
        ];

        if ($request->filled('password')){
            $rules ['password'] = 'required|confirmed|min:5';
        }

        $request->validate($rules);

        $user=User::find($id);

        $user->name = $request->name;
        $user->email = $request->email;
        // $user->is_active = $request->is_active;
        $user->department_id = $request->department_id;
        $user -> email = $request ->email;

        if($request->filled('password')){
            $user -> password = bcrypt($request->password);
        }
        

        $user->save();

        return redirect()->to('/user')->with('message','User is updaataed Successfully');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        $user->delete();

        return response()->json(['success' => true]);
    }
}
