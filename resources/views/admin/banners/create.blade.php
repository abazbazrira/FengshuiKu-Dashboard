@extends('adminlte::page')
@section('title', 'Create Banner')

@section('content_header')
    <h1>Create Banner</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                @include('admin.banners._form', ['types' => $types])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop
