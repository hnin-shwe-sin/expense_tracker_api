<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return response()->json([
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedFormData($request);
        $category = Category::create($validated);
        return response()->json($category, 201);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $this->validatedFormData($request, $category);
        $category->update($validated);
        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        return response()->json($category);
    }

    private function validatedFormData(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category?->id)],
            'type' => ['required', 'string', 'in:expense,income']
        ]);
    }
}
