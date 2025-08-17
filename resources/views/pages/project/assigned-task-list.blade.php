<div class="table-responsive">
    <table class="table table-hover table-danger" id="datatable">
        <thead>
            <tr>
                <th scope="col">Project Name</th>
                <th scope="col">Assigned To</th>
                <th scope="col">Assigned By</th>
                <th scope="col">Priority</th>
                <th scope="col">Status</th>
            </tr>
    
        </thead>
        
    </table>
</div>

@push('scripts')
    

    <script>

        let table = new DataTable('#datatable', {
            "ajax":{
                "url":"{{ route('assigned-task.datasource',$project->id) }}",
                "type":"POST",
                data: function(d){
                    d["_token"] = "{{ csrf_token() }}";
                }
            },
            processing:true,
            serverSide:true,
            columns:[
                {data:'title'},
                {data:'assigned_to'},
                {data:'assigned_by'},
                {data:'priority'},
                {data:'status'}
            ]
        });

    </script>
@endpush