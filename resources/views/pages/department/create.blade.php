@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="text-center bg-primary py-3 text-white">Create Department</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-8 m-auto">
                    {{ html()->form('POST')->route('department.store')->open() }}
                        @include('pages.department.form')
                    {{ html()->form()->close() }}

                </div>
            </div>
        </div>
    </div>

@endsection


