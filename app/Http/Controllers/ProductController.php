<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PAGE_SIZE = 15;

    public function productIndex(): View
    {
        $products = Product::query()
            ->select(['id', 'category', 'name', 'img', 'price', 'discount_price', 'quantity', 'desc'])
            ->latest('id')
            ->simplePaginate(self::PAGE_SIZE)
            ->withQueryString();

        return view('admin.product-view', compact('products'));
    }

    public function productAdd(): View
    {
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.product-add', compact('categories'));
    }

    public function productStore(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->productRules());
        $validated['img'] = $this->storeProductImage($request);

        Product::create($validated);

        return redirect()->route('productIndex')->with('message', 'Product created successfully!');
    }

    public function productDelete(int $id): RedirectResponse
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('productIndex')->with('message', 'Product deleted successfully!');
    }

    public function productEdit(int $id): View
    {
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);
        $product = Product::findOrFail($id);

        return view('admin.product-edit', compact('product', 'categories'));
    }

    public function productUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->productRules(updating: true));
        $product = Product::findOrFail($validated['id']);
        unset($validated['id']);

        if ($request->hasFile('img')) {
            $validated['img'] = $this->storeProductImage($request);
        } else {
            unset($validated['img']);
        }

        $product->update($validated);

        return redirect()->route('productIndex')->with('message', 'Product updated successfully!');
    }

    public function productSearch(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        $products = Product::query()
            ->select(['id', 'category', 'name', 'img', 'price', 'discount_price', 'quantity', 'desc'])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->latest('id')
            ->simplePaginate(self::PAGE_SIZE)
            ->withQueryString();

        return view('admin.product-view', compact('products'));
    }

    private function productRules(bool $updating = false): array
    {
        $rules = [
            'category' => ['required', 'string', 'max:255', 'exists:categories,name'],
            'name' => ['required', 'string', 'max:255'],
            'desc' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'quantity' => ['required', 'integer', 'min:0'],
            'img' => $updating
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120']
                : ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ];

        if ($updating) {
            $rules['id'] = ['required', 'integer', 'exists:products,id'];
        }

        return $rules;
    }

    private function storeProductImage(Request $request): string
    {
        $image = $request->file('img');
        $filename = Str::uuid().'.'.$image->extension();
        $image->storeAs('product-img', $filename, 'public');

        return $filename;
    }
}
