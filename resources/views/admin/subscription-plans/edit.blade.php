@extends('adminlte::page')
@section('title', 'Edit SubscriptionPlan')

@section('content_header')
    <h1>Edit SubscriptionPlan</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.subscription-plans.update', ['subscription_plan' => $item]) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.subscription-plans._form', [
                    'item' => $item,
                    'billingPeriods' => $billingPeriods,
                ])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop
