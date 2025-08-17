@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="text-center bg-primary py-3 text-white">Edit User ({{ $user->name }})</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-8 m-auto">
                    {{ html()->form('PUT')->route('user.update',$user->id)->open() }}
                        @include('pages.user.form')
                    {{ html()->form()->close() }}

                </div>
            </div>
        </div>
    </div>

@endsection


