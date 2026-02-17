@extends('adminlte::page')
@section('title', 'SubscriptionPlan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">SubscriptionPlan</h1>
        @can('admin.subscription-plans.create')
            <a href="{{ route('admin.subscription-plans.create') }}" class="btn btn-primary">Create</a>
        @endcan
    </div>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Price Amount</th>
                        <th>Billing Period</th>
                        <th>Duration</th>
                        <th>Is Active</th>
                        <th>Sort Order</th>
                        <th style="width:180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                        <tr>
                            <td>{{ $row->code }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->price_amount }}</td>
                            <td>{{ \App\Models\SubscriptionPlan::BILLING_PERIODS[$row->billing_period] }}</td>
                            <td>{{ $row->duration }}</td>
                            <td>
                                @if ($row->is_active)
                                    <span class="badge badge-success">ACTIVE</span>
                                @else
                                    <span class="badge badge-secondary">INACTIVE</span>
                                @endif
                            </td>
                            <td>{{ $row->sort_order }}</td>
                            <td>
                                @can('admin.subscription-plans.edit')
                                    <a class="btn btn-sm btn-warning"
                                        href="{{ route('admin.subscription-plans.edit', ['subscription_plan' => $row]) }}">Edit</a>
                                @endcan

                                @can('admin.subscription-plans.destroy')
                                    <form
                                        action="{{ route('admin.subscription-plans.destroy', ['subscription_plan' => $row]) }}"
                                        method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="99" class="text-center text-muted p-4">No data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $items->links() }}
        </div>
    </div>
@stop
