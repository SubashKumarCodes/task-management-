@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="text-center bg-primary text-white px-3 py-1">Department</h3>

            <a href="{{ route('department.create') }}" class="btn btn-info mt-5">Add New</a>
        </div>
        <div class="card-body">
            <table class="table table-hover table-responsive table-danger" id="datatable">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Department Name</th>
                        <th scope="col">Actions</th>
                    </tr>
        
                </thead>
                <tbody>
                   
                </tbody>
            </table>

            
        </div>
    </div>

@endsection

@push('scripts')
    

    <script>

        let table = new DataTable('#datatable', {
            "ajax":{
                "url":"{{ route('department.datasource') }}",
                "type":"POST",
                data: function(d){
                    d["_token"] = "{{ csrf_token() }}";
                }
            },
            processing:true,
            serverSide:true,
            columns:[
                {data:'id', searchable:true},
                {data:'department_name'},
                {data:'actions'}
            ]
        });

        $('#nameFilter,#activeFilter').on('input',function(){
            table.ajax.reload();
        });
    </script>
@endpush