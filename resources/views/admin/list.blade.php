@extends('admin.layout')
@section('content')
    @php
        use Illuminate\Support\Facades\DB;

        $rows = match ($page) {
            'products' => DB::table('products')
                ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                ->select('products.name as Product', 'categories.name as Category', 'products.price as Price', 'products.stock as Stock')
                ->orderBy('products.name')->get(),
            'orders' => DB::table('orders')
                ->leftJoin('users', 'users.id', '=', 'orders.user_id')
                ->select('orders.id as Order', 'users.name as Customer', 'orders.status as Status', 'orders.total as Total')
                ->orderByDesc('orders.id')->get(),
            'customers' => DB::table('users')->where('role', 'customer')
                ->select('name as Name', 'email as Email', 'phone as Phone', 'address as Address')
                ->orderBy('name')->get(),

            'reviews' => DB::table('reviews')
                ->leftJoin('users', 'users.id', '=', 'reviews.user_id')
                ->leftJoin('products', 'products.id', '=', 'reviews.product_id')
                ->select('users.name as Customer', 'products.name as Product', 'reviews.rating as Rating', 'reviews.comment as Comment')
                ->orderByDesc('reviews.id')->get(),
            default => collect(),
        };
    @endphp

    <h1>{{ ucfirst($page) }}</h1>

    <div class="card">
        @if($rows->isEmpty())
            <p>Nothing to show yet.</p>
        @else
            <table>
                <tr>
                    @foreach(array_keys((array) $rows->first()) as $heading)
                        <th>{{ $heading }}</th>
                    @endforeach
                </tr>
                @foreach($rows as $row)
                    <tr>
                        @foreach((array) $row as $value)
                            <td>{{ $value }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
@endsection