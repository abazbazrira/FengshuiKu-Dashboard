@extends('adminlte::page')
@section('title', 'Create SubscriptionPlan')

@section('content_header')
    <h1>Create SubscriptionPlan</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.subscription-plans.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.subscription-plans._form', ['billingPeriods' => $billingPeriods])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop
