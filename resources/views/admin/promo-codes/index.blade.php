@extends('adminlte::page')
@section('title', 'PromoCode')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">PromoCode</h1>
        @can('admin.promo-codes.create')
            <a href="{{ route('admin.promo-codes.create') }}" class="btn btn-primary">Create</a>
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
                        <th>Is Active</th>
                        <th>Discount Type</th>
                        <th>Discount Value</th>
                        <th class='text-right'>Max Discount</th>
                        <th class='text-right'>Min Subtotal</th>
                        <th>Start At</th>
                        <th>End At</th>
                        <th>Usage Limit Total</th>
                        <th>Usage Limit Per User</th>
                        <th style="width:180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                        <tr>
                            <td>{{ $row->code }}</td>
                            <td>{{ $row->name }}</td>
                            <td>
                                @if ($row->is_active)
                                    <span class="badge badge-success">ACTIVE</span>
                                @else
                                    <span class="badge badge-secondary">INACTIVE</span>
                                @endif
                            </td>
                            <td>{{ $row->discount_type }}</td>
                            <td>{{ $row->discount_value }}</td>
                            <td class='text-right'>
                                {{ isset($row->max_discount) ? 'Rp' . number_format($row->max_discount, 0, ',', '.') : 'Rp-' }}
                            </td>
                            <td class='text-right'>
                                {{ isset($row->min_subtotal) ? 'Rp' . number_format($row->min_subtotal, 0, ',', '.') : 'Rp-' }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($row->start_at)->format('Y-m-d') }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->end_at)->format('Y-m-d') }}</td>
                            <td>{{ $row->usage_limit_total }}</td>
                            <td>{{ $row->usage_limit_per_user }}</td>
                            <td>
                                @can('admin.promo-codes.edit')
                                    <a class="btn btn-sm btn-warning"
                                        href="{{ route('admin.promo-codes.edit', ['promo_code' => $row]) }}">Edit</a>
                                @endcan

                                @can('admin.promo-codes.destroy')
                                    <form action="{{ route('admin.promo-codes.destroy', ['promo_code' => $row]) }}"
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
