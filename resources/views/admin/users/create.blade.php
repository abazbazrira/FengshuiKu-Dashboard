@extends('adminlte::page')
@section('title', 'Create User')

@section('content_header')
    <h1>Create User</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.users._form', ['roles' => $roles])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop

@section('js')
    <script>
        $(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });
        });
    </script>
@stop
