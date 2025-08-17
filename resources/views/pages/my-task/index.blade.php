@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header ">
            <h3 class="text-center bg-primary text-white px-3 py-1">My Task List</h3>
        </div>
        <div class="card-body">
            <table class="table table-hover table-responsive table-danger" id="datatable">
                <thead>
                    <tr>
                        <th scope="col">Assigned By</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Description</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
        
                </thead>
                <tbody>
                   @foreach ($tasks as $task )
                       <tr>
                            <td>{{ $task->assignedBy->name }}</td>
                            <td>{{ $task->priority }}</td>
                            <td>{{ $task->description }}</td>
                            <td>{{ $task->status }}</td>
                            <td>
                                <a href="" class="btn btn-info">Details</a>
                                <a href="" class="btn btn-success">Take Action</a>
                            </td>
                       </tr>
                   @endforeach
                </tbody>
            </table>

            
        </div>
    </div>

@endsection

