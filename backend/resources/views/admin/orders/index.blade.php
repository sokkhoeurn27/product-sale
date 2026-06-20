@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <h1 class="mb-3">Orders</h1>
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Order</th><th>Customer</th><th>User</th><th>Status</th><th>Total</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_email }}</small></td>
                            <td>{{ $order->user?->email ?? 'Guest' }}</td>
                            <td>{{ $order->status }}</td>
                            <td>${{ $order->total }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
