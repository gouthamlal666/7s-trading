<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class BrandController extends Controller
{
    public function index(): View
    {
        $pageWarning = null;

        try {
            $brands = Brand::latest()->paginate(20);
        } catch (Throwable $e) {
            report($e);
            $brands = new LengthAwarePaginator(collect(), 0, 20);
            $pageWarning = 'Brands are temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.brands.index', compact('brands', 'pageWarning'));
    }

    public function create(): View
    {
        return view('admin.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
                'description' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ]);

            $data['slug'] = Str::slug($data['name']);
            $data['is_active'] = (bool) ($data['is_active'] ?? false);

            Brand::create($data);

            return redirect()->route('admin.brands.index')->with('status', 'Brand created successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'brand' => 'Unable to create brand right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255', 'unique:brands,name,'.$brand->id],
                'description' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ]);

            $data['slug'] = Str::slug($data['name']);
            $data['is_active'] = (bool) ($data['is_active'] ?? false);

            $brand->update($data);

            return redirect()->route('admin.brands.index')->with('status', 'Brand updated successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'brand' => 'Unable to update brand right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        try {
            if ($brand->products()->exists()) {
                return back()->withErrors(['brand' => 'Cannot delete brand with linked products.']);
            }

            $brand->delete();

            return redirect()->route('admin.brands.index')->with('status', 'Brand deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'brand' => 'Unable to delete brand right now. Please verify database settings and try again.',
            ]);
        }
    }
}
