<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const PAGE_SIZE = 15;

    public function categoryIndex(): View
    {
        return $this->categoryList();
    }

    public function categoryAdd(): View
    {
        return $this->categoryList();
    }

    public function categoryStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')],
        ]);

        Category::create($validated);

        return redirect()->route('categoryIndex')->with('message', 'Category created successfully!');
    }

    public function categoryEdit(int $id): View
    {
        $category = Category::findOrFail($id);

        return view('admin.category-edit', compact('category'));
    }

    public function categoryUpdate(Request $request): RedirectResponse
    {
        $id = $request->validate([
            'id' => ['required', 'integer', 'exists:categories,id'],
        ])['id'];
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($id),
            ],
        ]);

        Category::findOrFail($id)->update(['name' => $validated['name']]);

        return redirect()->route('categoryIndex')->with('message', 'Category updated successfully!');
    }

    public function categoryDelete(int $id): RedirectResponse
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('categoryIndex')->with('message', 'Category deleted successfully!');
    }

    private function categoryList(): View
    {
        $categories = Category::query()
            ->select(['id', 'name', 'created_at'])
            ->orderBy('name')
            ->simplePaginate(self::PAGE_SIZE)
            ->withQueryString();

        return view('admin.category-add', compact('categories'));
    }
}
