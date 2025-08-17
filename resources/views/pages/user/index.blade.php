@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="text-center bg-primary py-3 text-white">User Details</h3>


        </div>
        <div class="card-body">
            <div class="col-6 my-5 mx-auto">
                <div class="row mb-3">
                    <div class="col-2">
                        <label for="nameFilter" class="col-form-label">
                            Name:
                        </label>
                    </div>
                    <div class="col-10 ">
                        <input type="text" class="form-control" name="search" id="nameFilter" value="{{ request()->search }}">
                    </div>
                </div>
           
                <div class="row">
                    @php
                        $statusOptions = [
                            0=> 'No',
                            1=> 'Yes'
                        ];
                    @endphp

                    <div class="col-2">
                        <label for="is_active" class="col-form-label">
                            Status:
                        </label>
                    </div>

                    <div class="col-10">
                        {{ html()->select('is_active',$statusOptions,request()->is_active)->class('form-select')->id('activeFilter')->placeholder('--select status--') }}
                    </div>
                </div>
            </div>

            <div class="mb-5 ms-2 ">
                <a href="{{ route('project.create') }}" class="btn btn-success px-4">Add New User</a>
            </div>
            <table class="table table-hover table-responsive table-danger" id="datatable">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Department</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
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
                "url":"{{ route('user.datasource') }}",
                "type":"POST",
                data: function(d){
                    d['_token'] = '{{ csrf_token() }}';
                    d['name'] = $('#nameFilter').val();
                    d['is_active'] = $('#activeFilter').val();
                }
            },
            processing:true,
            serverSide:true,
            columns:[
                {data:'id', searchable:true},
                {data:'name'},
                {data:'email'},
                {data:'department_id'},
                {data:'is_active'},
                {data:'actions'}
            ]
        });

        $('#nameFilter,#activeFilter').on('input',function(){
            table.ajax.reload();
        });
    </script>
@endpush