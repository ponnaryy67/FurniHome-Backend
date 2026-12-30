<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pages = ['dashboard', 'shop', 'orders', 'wishlist', 'profile', 'address', 'reviews', 'settings'];
        $id = Auth::id();
        $saved = DB::table('wishlists')->where('user_id', $id)->pluck('product_id');

        $wishlistItems = DB::table('wishlists')
            ->join('products', 'products.id', '=', 'wishlists.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('wishlists.user_id', $id)
            ->orderByDesc('wishlists.id')
            ->get([
                'wishlists.id as wishlist_id',
                'products.id as product_id',
                'products.name',
                'products.price',
                'products.stock',
                'products.image',
                'categories.name as category_name',
                'categories.image as category_image',
            ])
            ->map(function ($item) {
                $item->image_url = $this->resolveImageUrl(
                    $item->image,
                    $item->category_name,
                    $item->category_image,
                    (int) $item->product_id
                );
                return $item;
            });

        $search = trim((string) $request->query('search', ''));
        $requestedPage = $request->query('page');

        if (in_array($requestedPage, $pages, true)) {
            $page = $requestedPage;
        } else {
            $page = $search !== '' ? 'shop' : 'dashboard';
        }

        $like = '%' . addcslashes($search, '%_\\') . '%';

        $products = Product::with('category')
            ->when($search !== '', function ($q) use ($like) {
                $q->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                });
            })
            ->latest()
            ->get()
            ->each(function ($p) {
                $p->image_url = $this->resolveImageUrl(
                    $p->image,
                    optional($p->category)->name,
                    optional($p->category)->image,
                    (int) $p->id
                );
            });

        return view('customer.index', [
            'page' => $page,
            'user' => Auth::user(),
            'saved' => $saved,
            'wishlistItems' => $wishlistItems,
            'orders' => Order::with('items.product')->where('user_id', $id)->latest()->get(),
            'products' => $products,
            'reviews' => DB::table('reviews')
                ->join('products', 'products.id', '=', 'reviews.product_id')
                ->where('reviews.user_id', $id)
                ->orderByDesc('reviews.id')
                ->get([
                    'reviews.id as review_id',
                    'products.id as product_id',
                    'products.name',
                    'reviews.rating',
                    'reviews.comment',
                ]),
        ]);
    }

    public function save(Request $request, string $action)
    {
        $user = Auth::user();

        if ($action === 'profile') {
            $user->forceFill($request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
            ]))->save();
        } elseif ($action === 'address') {
            $user->forceFill($request->validate([
                'phone' => 'required|string|max:50',
                'address' => 'required|string|max:500',
            ]))->save();
        } elseif ($action === 'password') {
            $data = $request->validate([
                'current_password' => 'required|current_password',
                'password' => 'required|min:8|confirmed',
            ]);
            $user->forceFill(['password' => $data['password']])->save();
        } elseif ($action === 'delete_review') {
            if ($request->filled('review_id')) {
                $data = $request->validate([
                    'review_id' => 'required|integer',
                ]);
                DB::table('reviews')
                    ->where('id', $data['review_id'])
                    ->where('user_id', $user->id)
                    ->delete();
            } else {
                $data = $request->validate([
                    'product_id' => 'required|integer',
                    'comment' => 'nullable|string|max:255',
                ]);
                $query = DB::table('reviews')
                    ->where('user_id', $user->id)
                    ->where('product_id', $data['product_id']);
                if (!empty($data['comment'])) {
                    $query->where('comment', $data['comment']);
                }
                $query->delete();
            }
        } else {
            $request->validate(['product_id' => 'required|integer|exists:products,id']);
            $product = Product::findOrFail($request->product_id);
            $key = ['user_id' => $user->id, 'product_id' => $product->id];

            if ($action === 'wishlist') {
                $row = DB::table('wishlists')->where($key);
                $row->exists() ? $row->delete() : DB::table('wishlists')->insert($key);
            } elseif ($action === 'review') {
                $data = $request->validate([
                    'rating' => 'required|integer|between:1,5',
                    'comment' => 'required|string|max:255',
                ]);
                abort_unless(
                    Order::where('user_id', $user->id)
                        ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
                        ->exists(),
                    403
                );
                DB::table('reviews')->insert([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'rating' => $data['rating'],
                    'comment' => $data['comment'],
                ]);
            } elseif ($action === 'order') {
                DB::transaction(function () use ($user, $product) {
                    $p = Product::lockForUpdate()->findOrFail($product->id);
                    abort_if($p->stock < 1, 422, 'Out of stock');
                    $order = Order::create([
                        'user_id' => $user->id,
                        'status' => 'pending',
                        'total' => $p->price,
                    ]);
                    $order->items()->create([
                        'product_id' => $p->id,
                        'quantity' => 1,
                        'price' => $p->price,
                    ]);
                    $p->decrement('stock');
                });
            } else {
                abort(404);
            }
        }

        return back()->with('ok', 'Done!');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if ($q === '') {
            return response()->json([]);
        }

        $like = '%' . addcslashes($q, '%_\\') . '%';

        $items = Product::with('category')
            ->where(function ($sub) use ($like) {
                $sub->where('name', 'like', $like)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            })
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($p) {
                $cat = $p->category;
                $img = $this->resolveImageUrl(
                    $p->image,
                    optional($cat)->name,
                    optional($cat)->image,
                    (int) $p->id
                );

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price' => number_format((float) $p->price, 2),
                    'stock' => (int) $p->stock,
                    'image' => $img,
                    'fallback_image' => $this->fallbackUrl(optional($cat)->name, (int) $p->id),
                    'url' => route('customer.dashboard', ['page' => 'shop', 'search' => $p->name]),
                ];
            });

        return response()->json($items);
    }

    private function resolveLocalPath(?string $path): ?string
    {
        $trim = trim((string) $path);
        if ($trim === '') {
            return null;
        }
        if (Str::startsWith($trim, ['http://', 'https://'])) {
            return $trim;
        }

        $clean = ltrim(preg_replace('#^(storage/|public/)#', '', $trim), '/');

        if (is_file(public_path('storage/' . $clean))) {
            return asset('storage/' . $clean) . '?v=' . @filemtime(public_path('storage/' . $clean));
        }
        if (is_file(public_path($clean))) {
            return asset($clean) . '?v=' . @filemtime(public_path($clean));
        }

        return null;
    }

    private function fallbackUrl(?string $categoryName, int $productId = 0): string
    {
        $slug = Str::slug($categoryName ?? 'furniture');
        $seed = $productId > 0 ? ($slug . '-' . $productId) : ($slug ?: 'furniture');
        return 'https://picsum.photos/seed/' . $seed . '/800/600';
    }

    private function resolveImageUrl(
        ?string $productPath,
        ?string $categoryName = null,
        ?string $categoryPath = null,
        int $productId = 0
    ): string {
        if ($url = $this->resolveLocalPath($productPath)) {
            return $url;
        }
        if ($url = $this->resolveLocalPath($categoryPath)) {
            return $url;
        }
        return $this->fallbackUrl($categoryName, $productId);
    }
}


