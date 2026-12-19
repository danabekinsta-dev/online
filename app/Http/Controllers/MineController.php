<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Save;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MineController extends Controller
{
    private const CATALOG_PAGE_SIZE = 8;
    private const ADMIN_PAGE_SIZE = 15;

    public function dashboard(Request $request): View
    {
        if ((int) $request->user()->user_type === 1) {
            $orderStats = Order::query()
                ->selectRaw('COUNT(*) as total_orders')
                ->selectRaw('COALESCE(SUM(CASE WHEN order_status = ? THEN 1 ELSE 0 END), 0) as processing_orders', ['Processing'])
                ->first();
            $stats = [
                'products' => Product::query()->count(),
                'categories' => Category::query()->count(),
                'orders' => (int) $orderStats->total_orders,
                'pendingOrders' => (int) $orderStats->processing_orders,
                'customers' => User::query()->where('user_type', 0)->count(),
            ];
            $recentOrders = Order::query()
                ->select(['id', 'user_name', 'product_name', 'quantity', 'total_price', 'order_status', 'created_at'])
                ->latest('id')
                ->limit(8)
                ->get();

            return view('admin.home', compact('stats', 'recentOrders'));
        }

        $products = $this->catalogProducts();

        return view('home.index', compact('products'));
    }

    public function indexHomeProduct(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $products = $this->catalogProducts($search);

        return view('home.index', compact('products', 'search'));
    }

    public function descProduct(int $id): View
    {
        $product = Product::findOrFail($id);

        return view('home.product-desc', compact('product'));
    }

    public function descriptionProduct(Request $request, int $id): View
    {
        $product = Save::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return view('home.desc-product', compact('product'));
    }

    public function addToCart(Request $request, int $id): RedirectResponse
    {
        return $this->storeProductInCart($request, $id);
    }

    public function addToCartSaved(Request $request, int $id): RedirectResponse
    {
        $savedProduct = Save::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if (! Product::query()->whereKey((int) $savedProduct->product_id)->exists()) {
            return back()->with('message', 'This product is no longer available.');
        }

        return $this->storeProductInCart($request, (int) $savedProduct->product_id);
    }

    public function cartViewProduct(Request $request): View
    {
        $carts = Cart::query()
            ->select(['id', 'img', 'product_name', 'total_price'])
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->get();

        return view('home.cart-view-product', compact('carts'));
    }

    public function deleteFromCart(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $id): void {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            Cart::query()
                ->where('user_id', $user->id)
                ->whereKey($id)
                ->delete();
        });

        return back()->with('message', 'Product deleted from cart.');
    }

    public function addToOrder(Request $request): RedirectResponse
    {
        $user = $request->user();

        $orderPlaced = DB::transaction(function () use ($user): bool {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            // Lock inventory before cart rows, matching the add-to-cart lock order.
            $initialCartItems = Cart::query()
                ->where('user_id', $user->id)
                ->orderBy('id')
                ->get(['product_id']);

            if ($initialCartItems->isEmpty()) {
                return false;
            }

            $products = Product::query()
                ->whereIn('id', $initialCartItems->pluck('product_id')->unique())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $cartItems = Cart::query()
                ->where('user_id', $user->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if (
                $cartItems->isEmpty()
                || $cartItems->pluck('product_id')->unique()->diff($products->keys())->isNotEmpty()
            ) {
                return false;
            }

            // Validate all lines and aggregate quantities per product before changing stock.
            // Older carts can contain multiple rows for the same product.
            $quantitiesByProduct = [];

            foreach ($cartItems as $cartItem) {
                $productId = (int) $cartItem->product_id;
                $product = $products->get($productId);
                $quantityValue = (string) $cartItem->quantity;

                if (
                    ! $product
                    || ! ctype_digit($quantityValue)
                    || ! is_numeric($cartItem->price)
                    || ! is_finite((float) $cartItem->price)
                    || (float) $cartItem->price < 0
                ) {
                    return false;
                }

                $quantity = (int) $quantityValue;

                if ($quantity < 1) {
                    return false;
                }

                $quantitiesByProduct[$productId] = ($quantitiesByProduct[$productId] ?? 0) + $quantity;
            }

            foreach ($quantitiesByProduct as $productId => $quantity) {
                if ((int) $products->get($productId)->quantity < $quantity) {
                    return false;
                }
            }

            foreach ($cartItems as $cartItem) {
                $product = $products->get((int) $cartItem->product_id);
                $quantity = (int) $cartItem->quantity;
                $unitPrice = (float) $cartItem->price;
                $totalPrice = number_format($unitPrice * $quantity, 2, '.', '');

                Order::create([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'address' => $user->address,
                    'product_name' => $product->name,
                    'product_price' => number_format($unitPrice, 2, '.', ''),
                    'total_price' => $totalPrice,
                    'quantity' => $quantity,
                    'img' => $product->img ?? $cartItem->img,
                    'order_status' => 'Processing',
                ]);

                $product->quantity = (int) $product->quantity - $quantity;
                $product->save();
            }

            Cart::query()->where('user_id', $user->id)->delete();

            return true;
        });

        $message = $orderPlaced
            ? 'Your order is accepted!'
            : 'Your cart is empty or one of the products is no longer in stock.';

        return back()->with('message', $message);
    }

    public function viewAllOrders(): View
    {
        $orders = Order::query()
            ->select(['id', 'user_name', 'phone', 'email', 'address', 'product_name', 'product_price', 'total_price', 'quantity', 'order_status', 'img'])
            ->latest('id')
            ->simplePaginate(self::ADMIN_PAGE_SIZE)
            ->withQueryString();

        return view('admin.viewAllOrders', compact('orders'));
    }

    public function orderSearch(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $orders = Order::query()
            ->select(['id', 'user_name', 'phone', 'email', 'address', 'product_name', 'product_price', 'total_price', 'quantity', 'order_status', 'img'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('user_name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->simplePaginate(self::ADMIN_PAGE_SIZE)
            ->withQueryString();

        return view('admin.viewAllOrders', compact('orders'));
    }

    public function updateStatus(int $id): RedirectResponse
    {
        Order::findOrFail($id)->update(['order_status' => 'Accepted']);

        return back()->with('message', 'Order accepted.');
    }

    public function addToSave(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $savedProduct = Save::query()->firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => (string) $product->id,
            ],
            [
                'category' => $product->category,
                'name' => $product->name,
                'desc' => $product->desc,
                'price' => $product->price,
                'discount_price' => $product->discount_price,
                'quantity' => $product->quantity,
                'img' => $product->img,
            ]
        );

        $message = $savedProduct->wasRecentlyCreated
            ? 'Product saved.'
            : 'Product is already saved.';

        return back()->with('message', $message);
    }

    public function viewSavedProduct(Request $request): View
    {
        $saved = Save::query()
            ->select(['id', 'img', 'name', 'price', 'discount_price'])
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->simplePaginate(12)
            ->withQueryString();

        return view('home.viewSavedProduct', compact('saved'));
    }

    public function deleteFromSaved(Request $request, int $id): RedirectResponse
    {
        Save::query()
            ->where('user_id', $request->user()->id)
            ->whereKey($id)
            ->delete();

        return back()->with('message', 'Product deleted from saved items.');
    }

    public function pdf(int $id)
    {
        $desc = Order::findOrFail($id);
        $pdf = Pdf::loadView('admin.pdf', compact('desc'));

        return $pdf->download('invoice.pdf');
    }

    public function pfd(int $id): View
    {
        $desc = Order::findOrFail($id);

        return view('admin.pdf', compact('desc'));
    }

    private function catalogProducts(?string $search = null)
    {
        return Product::query()
            ->select(['id', 'category', 'name', 'price', 'discount_price', 'quantity', 'img'])
            ->when($search !== null && $search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->latest('id')
            ->simplePaginate(self::CATALOG_PAGE_SIZE)
            ->withQueryString();
    }

    private function storeProductInCart(Request $request, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);
        $user = $request->user();
        $requestedQuantity = (int) $validated['quantity'];

        $added = DB::transaction(function () use ($productId, $requestedQuantity, $user): bool {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($productId);
            $unitPrice = $product->discount_price ?? $product->price;
            $availableQuantity = (int) $product->quantity;

            if (! is_numeric($unitPrice) || $availableQuantity < 1) {
                return false;
            }

            $existingCarts = Cart::query()
                ->where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $newQuantity = $requestedQuantity + $existingCarts->sum(
                fn (Cart $cart): int => (int) $cart->quantity
            );

            if ($newQuantity > $availableQuantity) {
                return false;
            }

            $unitPrice = number_format((float) $unitPrice, 2, '.', '');
            $cartData = [
                'product_id' => $product->id,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'address' => $user->address ?? '',
                'product_name' => $product->name,
                'img' => $product->img ?? '',
                'price' => $unitPrice,
                'total_price' => number_format((float) $unitPrice * $newQuantity, 2, '.', ''),
                'quantity' => $newQuantity,
            ];

            $existingCart = $existingCarts->shift();

            if ($existingCart) {
                $existingCart->update($cartData);

                if ($existingCarts->isNotEmpty()) {
                    Cart::query()->whereIn('id', $existingCarts->pluck('id'))->delete();
                }
            } else {
                Cart::create($cartData);
            }

            return true;
        });

        if (! $added) {
            return back()->with('message', 'We do not have enough products in stock.');
        }

        return redirect()->route('cartViewProduct');
    }
}
