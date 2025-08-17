@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header ">
            <h3 class="text-center bg-primary text-white px-3 py-1">Assign Permission to Role <b>{{ $role->name }}</b> </h3>

        </div>
        <div class="card-body">
            <form action="{{ route('role.assign-permission', $role->id) }}" method="post">
                @csrf
                <table>
                    {{-- <table class="table table-hover table-responsive table-danger" id="datatable"> --}}
                        <thead>
                            <tr>
                                {{-- <th scope="col">Id</th> --}}
                                <th scope="col"></th>
                                <th scope="col">Permission Name</th>
                                {{-- <th scope="col">Actions</th> --}}
                            </tr>
                
                        </thead>
                        <tbody>
                            @foreach ($permissions as $permission)
                                <tr>
                                    <td>
                                        <input type="checkbox" 
                                            name="permission[{{ $permission->id }}]" 
                                            @if (auth()->user()->hasPermissionTo($permission->id)) checked @endif
                                        >
                                    </td>
                                    <td>{{ $permission->name }}</td>
                                </tr>
                            @endforeach

                            
                            
                            {{-- @foreach ($permissions as $permission)
                                <tr>
                                    <td><input type="checkbox" class="" name="permission[{{ $permission->id }}]"
                                        @if (auth()->user()->hasPermissionTo($permission->id))
                                            checked
                                        
                                        @endif
                                        
                                        ></td>
                                    <td>{{ $permission->name }}</td>
                                </tr>
                           @endforeach --}}
                        </tbody>
                    </table>
                    <button class="btn btn-primary" type="submit">Assign</button>
            </form>

            
        </div>
    </div>

@endsection


