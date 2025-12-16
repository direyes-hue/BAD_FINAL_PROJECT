<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Display all categories
    public function index()
    {
        $categories = Category::paginate(10);
        return view('categories.index', compact('categories'));
    }

    // Show form for creating new category
    public function create()
    {
        return view('categories.create');
    }

    // Store category in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'required|string|max:1000'
        ]);

        Category::create($validated);
        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }

    // Show single category
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    // Show form for editing category
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Update category in database
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'required|string|max:1000'
        ]);

        $category->update($validated);
        return redirect()->route('categories.show', $category)->with('success', 'Category updated successfully');
    }

    // Delete category from database
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully');
    }
}
