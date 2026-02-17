@extends('adminlte::page')

@section('title', 'Edit AI Config')

@section('content_header')
    <h1>Edit AI Configuration</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <form action="{{ route('admin.ai-configs.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @include('admin.ai-configs._form', ['item' => $item])
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Configuration</button>
                        <a href="{{ route('admin.ai-configs.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
