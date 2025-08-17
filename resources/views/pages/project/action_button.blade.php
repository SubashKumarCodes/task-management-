
<a href="{{ route('project.assign-task',$record->id) }}" class="btn btn-sm btn-success">Assign Task</a>



<a href="{{ route('project.show',$record->id) }}" class="btn btn-sm btn-secondary">Details</a>



<a href="{{ route('project.edit',$record->id) }}" class="btn btn-sm btn-info">Edit</a>



<a href="{{ route('project.destroy',$record->id) }}" class="btn btn-sm btn-danger" onclick="deleteRow(this,{{ $record->id }})">Delete</a>


