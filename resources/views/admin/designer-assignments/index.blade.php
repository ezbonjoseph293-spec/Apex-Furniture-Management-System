
@extends('layouts.admin')

@section('title', 'Designer Assignments | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Designer Assignments</h1>
        <p class="muted">Assign designers to confirmed orders requiring design work.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2>Orders Awaiting Design</h2>
        <p class="muted">Select an active designer for each eligible order.</p>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Client</th>
                    <th>Order Status</th>
                    <th>Assigned Designer</th>
                    <th>Assign Designer</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>

                        <td>
                            {{ $order->client?->user?->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                        </td>

                        <td>
                            {{ $order->designer?->name ?? 'Not assigned' }}
                        </td>

                        <td>
                            @if(in_array($order->status, ['confirmed', 'design'], true))
                                <form method="POST"
                                      action="{{ route('admin.designer-assignments.update', $order) }}"
                                      class="assignment-form">
                                    @csrf
                                    @method('PUT')

                                    <select name="designer_id" required>
                                        <option value="">Select designer</option>

                                        @foreach($designers as $designer)
                                            <option value="{{ $designer->id }}"
                                                @selected($order->designer_id == $designer->id)>
                                                {{ $designer->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="btn btn-primary">
                                        Assign
                                    </button>
                                </form>
                            @else
                                <span class="muted">Assignment locked</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No orders currently require designer assignment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $orders->links() }}
    </div>
</div>

@endsection
