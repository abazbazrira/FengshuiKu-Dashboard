@extends('adminlte::page')
@section('title', 'Edit PromoCode')

@section('content_header')
    <h1>Edit PromoCode</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.promo-codes.update', ['promo_code' => $item]) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.promo-codes._form', ['item' => $item, 'discountTypes' => $discountTypes])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop
