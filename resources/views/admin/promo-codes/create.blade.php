@extends('adminlte::page')
@section('title', 'Create PromoCode')

@section('content_header')
    <h1>Create PromoCode</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.promo-codes.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.promo-codes._form', ['discountTypes' => $discountTypes])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop
