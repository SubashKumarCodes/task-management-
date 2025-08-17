@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header ">
            <h3 class="text-center bg-primary text-white px-3 py-1">Role List</h3>
        </div>
        <div class="card-body">
            <table class="table table-hover table-responsive table-danger" id="datatable">
                <thead>
                    @if (session('success'))
                        <div class="alert alert-success text-center">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Role Name</th>
                        <th scope="col">Actions</th>
                    </tr>
        
                </thead>
                <tbody>
                   @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                <a href="{{ route('role.edit',$role->id) }}" class="btn btn-sm btn-info">Edit Role</a>
                                <a href="{{ route('role.assign-permission', $role->id) }}" class="btn btn-sm btn-success">Assign Permission</a>
                                
                            </td>
                        </tr>
                   @endforeach
                </tbody>
            </table>

            
        </div>
    </div>

@endsection

