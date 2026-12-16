<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderBy('name')->get();
        return view('admin.categories', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|string|max:100|unique:categories,name']));
        return back()->with('ok', 'Category added.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('ok', 'Category deleted.');
    }
}
