@extends('layouts.app')

@section('content')

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center bg-primary py-3 text-white">Details for Project {{ $project->project_name }}</h3>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        
                            <tr>
                                <th>Project Name</th>
                                <td>{{ $project->project_name }}</td>
                            </tr>
                            <tr>
                                <th>Start Date</th>
                                <td>{{ $project->start_date }}</td>
                            </tr>
                            <tr>
                                <th>End Date</th>
                                <td>{{ $project->end_date }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $project->description }}</td>
                            </tr>
                            <tr>
                                <th>Priority</th>
                                <td>{{ $project->priority }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>{{ $project->status }}</td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $project->created_at }}</td>
                            </tr>
                        
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center bg-primary py-3 text-white">Assigned Task List</h3>
                </div>
                <div class="card-body">
                    @include('pages.project.assigned-task-list')
                </div>
            </div>
        </div>
    </div>

@endsection


