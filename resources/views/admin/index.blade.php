@extends('admin.layout')
@section('content')
@php
    use Illuminate\Support\Facades\DB;

    $stats = [
        'Total sales' => '$' . number_format(DB::table('orders')->where('status', '!=', 'cancelled')->sum('total'), 2),
        'Orders' => DB::table('orders')->count(),
        'Customers' => DB::table('users')->where('role', 'customer')->count(),
        'Products' => DB::table('products')->count(),
        'Categories' => DB::table('categories')->count(),
    ];

    $orders = DB::table('orders')
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->select('orders.id', 'orders.status', 'orders.total', 'users.name')
        ->orderByDesc('orders.id')->limit(5)->get();

    $lowStock = DB::table('products')->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get();
@endphp

<h1>Dashboard</h1>

<div class="stats">
    @foreach($stats as $label => $value)
        <div class="card"><b>{{ $value }}</b>{{ $label }}</div>
    @endforeach
</div>

<div class="card">
    <h2>Recent orders</h2>
    <table>
        <tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th></tr>
        @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>${{ number_format($order->total, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">No orders yet.</td></tr>
        @endforelse
    </table>
</div>

<div class="card">
    <h2>Low stock (5 or fewer)</h2>
    <table>
        <tr><th>Product</th><th>Stock</th></tr>
        @forelse($lowStock as $product)
            <tr><td>{{ $product->name }}</td><td>{{ $product->stock }}</td></tr>
        @empty
            <tr><td colspan="2">All products have enough stock.</td></tr>
        @endforelse
    </table>
</div>
@endsection



