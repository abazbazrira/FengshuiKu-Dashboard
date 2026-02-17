@extends('adminlte::page')

@section('title', 'Edit Knowledge')

@section('content_header')
    <h1>Edit Knowledge</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <form action="{{ route('admin.knowledges.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @include('admin.knowledges._form', ['item' => $item])
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Knowledge</button>
                        <a href="{{ route('admin.knowledges.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
