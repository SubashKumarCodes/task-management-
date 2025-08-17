<div class="mb-3">
    <label class="form-label">User Name</label>
    
    {{ html()->text('name',$user->name ?? null)->class('form-control') }}
    @error('name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    
    {{ html()->text('email',$user->email ?? null)->class('form-control') }}
    @error('email')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label">Password</label>
    
    {{ html()->password('password',)->class('form-control') }}
    @error('password')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label">Conform Password</label>
    
    {{ html()->password('password_confirmation',)->class('password_confirmation form-control') }}
    @error('password')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label">Department</label>
    
    {{ html()->select('department_id',\App\Models\Department::pluck('department_name', 'id')->toArray(), $user->department_id ?? null)->class('form-select')->placeholder('--select--') }}
    @error('daprtment_name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label">Status</label>
    
    {{ html()->select('is_active', [ 0=> 'No', 1=> 'Yes'], $user->is_active ?? null)->class('form-control')->placeholder('--select--') }}
    @error('is_active')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


<button class="btn btn-primary" type="submit">Save</button>