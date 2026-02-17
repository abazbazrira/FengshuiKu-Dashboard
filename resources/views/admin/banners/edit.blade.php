@extends('adminlte::page')
@section('title', 'Edit Banner')

@section('content_header')
    <h1>Edit Banner</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.banners.update', ['banner' => $item]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.banners._form', ['item' => $item, 'types' => $types])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop
