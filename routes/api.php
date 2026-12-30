<?php

use App\Models\{Category, Order, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Route};

// Anyone can see products
Route::get('/products', fn () => Product::latest()->get());

// Log in and get a token
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    abort_unless(
        $user && Hash::check($request->password, $user->password),
        401,
        'Wrong email or password'
    );

    return [
        'token' => $user->createToken('react')->plainTextToken,
        'user' => $user
    ];
})->middleware('throttle:5,1');



// Sign up a new customer
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'full_name' => 'required|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
    ]);

    $user = User::create([
    'name' => $data['full_name'],
    'email' => $data['email'],
    'password' => Hash::make($data['password']),
]);

    return ['token' => $user->createToken('react')->plainTextToken, 'user' => $user->refresh()];
})->middleware('throttle:5,1');

// Only logged-in customers
Route::middleware(['auth:sanctum', 'role:customer'])->group(function () {

    Route::post('/wishlist/sync', function (Request $request) {
        $data = $request->validate([
            'items' => 'present|array',
            'items.*.id' => 'nullable|integer|exists:products,id',
            'items.*.name' => 'required|string|max:255',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.image' => 'nullable|string|max:2048',
        ]);
        $userId = $request->user()->id;

        DB::transaction(function () use ($data, $userId) {
            $category = Category::firstOrCreate(['name' => 'Other']);
            DB::table('wishlists')->where('user_id', $userId)->delete();

            foreach ($data['items'] as $item) {
                $product = ! empty($item['id'])
                    ? Product::find($item['id'])
                    : Product::where('name', $item['name'])->first();

                if (! $product) {
                    $product = Product::create([
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'stock' => 20,
                        'image' => $item['image'] ?? null,
                    ]);
                } else {
                    $updates = [];
                    if (! empty($item['image']) && empty($product->image)) {
                        $updates['image'] = $item['image'];
                    }
                    if ((int) $product->stock <= 0) {
                        $updates['stock'] = 20;
                    }
                    if ($updates) {
                        $product->update($updates);
                    }
                }

                DB::table('wishlists')->updateOrInsert([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                ]);
            }
        });

        return ['message' => 'Wishlist saved'];
    });

    // Place an order from React cart items
    Route::post('/order', function (Request $request) {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|integer|exists:products,id',
            'items.*.name' => 'required|string|max:255',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($data, $user) {
            $total = 0;
            $prepared = [];

            foreach ($data['items'] as $item) {
                $query = Product::lockForUpdate();
                $product = ! empty($item['id'])
                    ? $query->find($item['id'])
                    : $query->where('name', $item['name'])->first();

                if (! $product) {
                    $category = Category::firstOrCreate(['name' => 'Other']);
                    $product = Product::create([
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'stock' => max(20, (int) $item['qty']),
                        'image' => null,
                    ]);
                }

                // បើចង់ទប់ពេល stock មិនគ្រប់វិញ ឱ្យបើកជួរខាងក្រោមនេះ៖
                // abort_if($product->stock < $item['qty'], 422, "Out of stock: {$product->name}");

                $unitPrice = (float) $product->price > 0 ? (float) $product->price : (float) $item['price'];
                $total += $unitPrice * $item['qty'];
                $prepared[] = [
                    'product' => $product,
                    'qty' => (int) $item['qty'],
                    'price' => $unitPrice,
                ];
            }

            $orderPayload = [
                'user_id' => $user->id,
                'total' => $total,
            ];

            $order = Order::create($orderPayload);

            foreach ($prepared as $row) {
                $order->items()->create([
                    'product_id' => $row['product']->id,
                    'quantity' => $row['qty'],
                    'price' => $row['price'],
                ]);

                $nextStock = max(0, (int) $row['product']->stock - $row['qty']);
                $row['product']->update(['stock' => $nextStock]);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Order placed',
            'order_id' => $order->id,
        ], 201);
    });
});




