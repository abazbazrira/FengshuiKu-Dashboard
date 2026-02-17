@extends('adminlte::page')

@section('title', 'Create AI Config')

@section('content_header')
    <h1>Create AI Configuration</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <form action="{{ route('admin.ai-configs.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @include('admin.ai-configs._form')
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save Configuration</button>
                        <a href="{{ route('admin.ai-configs.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
