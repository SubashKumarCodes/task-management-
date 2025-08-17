<a href="{{ route('user.edit',$record->id) }}" class="btn btn-sm btn-info">Edit</a>



<a href="{{ route('user.destroy',$record->id) }}" class="btn btn-sm btn-danger" onclick="deleteRow(this,{{ $record->id }})">Delete</a>


