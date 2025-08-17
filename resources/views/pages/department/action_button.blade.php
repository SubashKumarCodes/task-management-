<a href="{{ route('department.edit',$record->id) }}" class="btn btn-sm btn-info">Edit</a>



<a href="{{ route('department.destroy',$record->id) }}" class="btn btn-sm btn-danger" onclick="deleteRow(this,{{ $record->id }})">Delete</a>

