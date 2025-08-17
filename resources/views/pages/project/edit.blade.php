@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="text-center bg-primary py-3 text-white">Edit Project ({{ $project->project_name }})</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-8 m-auto">
                    {{ html()->form('PUT')->route('project.update',$project->id)->open() }}
                        @include('pages.project.form')
                    {{ html()->form()->close() }}

                </div>
            </div>
        </div>
    </div>

@endsection


