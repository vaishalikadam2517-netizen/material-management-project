<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories (CRUD - Read/Display)
     */
    public function index()
    {
        // Get all non-deleted categories ordered by name
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Store a newly created category (CRUD - Create/Add)
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|unique:categories|max:255'
        ]);

        // Create new category with validated data
        Category::create($request->all());

        // Redirect back with success message
        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Update the specified category (CRUD - Update)
     */
    public function update(Request $request, Category $category)
    {
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id . '|max:255'
        ]);

        // Update the category with validated data
        $category->update($request->all());

        // Redirect back with success message
        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category (CRUD - Delete) - Soft delete
     */
    public function destroy(Category $category)
    {
        // Soft delete the category (it will be moved to trash)
        $category->delete();

        // Redirect back with success message
        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}