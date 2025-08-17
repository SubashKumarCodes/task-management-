@extends('layouts.app')

@section('content')

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center bg-primary py-3 text-white">Assign New Task for Project {{ $project->project_name }}</h3>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        {{ implode('', $errors->all('<div>:message</div>')) }}
                     @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    
                    @if(session('success'))
                        <div class="alert alert-danger">{{ session('success') }}</div>
                    @endif
                        

                    {{ html()->form('POST')->route('project.assign-task',$project->id)->open() }}

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            
                            {{ html()->text('title',$project->project_name ?? null)->class('form-control') }}
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            
                            {{ html()->text('start_date',$project->start_date ?? null)->class('form-control ')->disabled() }}
                            @error('start_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            
                            {{ html()->text('end_date',$project->end_date ?? null)->class('form-control ')->disabled() }}
                            @error('end_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assigned By</label> 
                            {{ html()->text('assigned_by',auth()->user()->name)->class('form-control ')->disabled() }}
                            @error('assigned_by')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assigned To</label>
                            
                            {{ html()->select('assigned_to[]',$userOptions)->class('tomselect')->multiple() }}
                            @error('assigned_to')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            
                            {{ html()->textarea('description',$project->description ?? null)->rows(2)->class('form-control') }}
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            
                            {{ html()->select('priority',['High'=>'High', 'Medium'=> 'Medium','Low'=>'Low'],$project->priority ?? null)->class('form-select')->placeholder('--select--') }}
                            @error('priority')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <button class="btn btn-primary" type="submit">Save</button>
                    {{ html()->form()->close() }}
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


