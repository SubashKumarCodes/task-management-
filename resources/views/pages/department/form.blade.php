<div class="mb-3">
    <label class="form-label">Department Name</label>
    
    {{ html()->text('department_name',$department->department_name ?? null)->class('form-control') }}
    @error('name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<button class="btn btn-primary" type="submit">Save</button>