<div class="mb-3">
    <label class="form-label">Project Name</label>
    
    {{ html()->text('project_name',$project->project_name ?? null)->class('form-control') }}
    @error('project_name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Start Date</label>
    
    {{ html()->text('start_date',$project->start_date ?? null)->class('form-control datepickr') }}
    @error('start_date')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">End Date</label>
    
    {{ html()->text('end_date',$project->end_date ?? null)->class('form-control datepickr') }}
    @error('end_date')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    
    {{ html()->textarea('description',$project->description ?? null)->rows(2)->class('form-control datepickr') }}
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