@extends('adminlte::page')
@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.members.update', ['member' => $item]) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.members._form', ['item' => $item])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop
