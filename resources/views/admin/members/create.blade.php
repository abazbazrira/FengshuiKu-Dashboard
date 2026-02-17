@extends('adminlte::page')
@section('title', 'Create Member')

@section('content_header')
    <h1>Create Member</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.members.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.members._form')
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop
