<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    public function index(): View
    {
        $pageWarning = null;

        try {
            $categories = Category::latest()->paginate(20);
        } catch (Throwable $e) {
            report($e);
            $categories = new LengthAwarePaginator(collect(), 0, 20);
            $pageWarning = 'Categories are temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.categories.index', compact('categories', 'pageWarning'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        try {
            Category::create($data);

            return redirect()->route('admin.categories.index')->with('status', 'Category created successfully.');
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors([
                'category' => 'Unable to create category right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,'.$category->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        try {
            $category->update($data);

            return redirect()->route('admin.categories.index')->with('status', 'Category updated successfully.');
        } catch (QueryException $e) {
            report($e);

            return back()->withErrors([
                'category' => 'Unable to update category right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            if ($category->products()->exists()) {
                return back()->withErrors(['category' => 'Cannot delete category with linked products.']);
            }

            $category->delete();

            return redirect()->route('admin.categories.index')->with('status', 'Category deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'category' => 'Unable to delete category right now. Please verify database settings and try again.',
            ]);
        }
    }
}
