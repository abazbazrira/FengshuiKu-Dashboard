@extends('adminlte::page')

@section('title', 'Create Knowledge')

@section('content_header')
    <h1>Create Knowledge</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <form action="{{ route('admin.knowledges.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @include('admin.knowledges._form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save Knowledge</button>
                        <a href="{{ route('admin.knowledges.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
