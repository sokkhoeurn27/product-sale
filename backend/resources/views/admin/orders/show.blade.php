@extends('layouts.admin')

@section('title', 'Order Detail')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="row g-3">
        <div class="col-md-5">
            <div class="card card-body">
                <h2 class="h5">Customer</h2>
                <p class="mb-1">{{ $order->customer_name }}</p>
                <p class="mb-1">{{ $order->customer_email }}</p>
                <p class="mb-1">{{ $order->customer_phone }}</p>
                <p class="mb-0">{{ $order->shipping_address }}</p>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card card-body">
                <h2 class="h5">Status</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="form-select">
                        @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ $item->price }}</td>
                            <td>${{ $item->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Subtotal</th><th>${{ $order->subtotal }}</th></tr>
                    <tr><th colspan="3" class="text-end">Tax</th><th>${{ $order->tax }}</th></tr>
                    <tr><th colspan="3" class="text-end">Total</th><th>${{ $order->total }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
