<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Helpers\Activity;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display category list
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // SEARCH
        if ($request->search) {

            $query->where('category_name', 'like', '%' . $request->search . '%');

        }

        $categories = $query->latest()->paginate(10);

        return view('super-admin.categories.index', compact('categories'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('super-admin.categories.create');
    }

    /**
     * Store category
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|max:255|unique:categories,category_name',
        ]);

        $category = Category::create([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        Activity::log(
            'Category',
            'Create',
            "Created category {$category->category_name}."
        );

        return redirect()
            ->route('super-admin.categories.index')
            ->with('success', 'Category created successfully');
    }

    /**
     * Show category detail
     */
    public function show(Category $category)
    {
        return view('super-admin.categories.show', compact('category'));
    }

    /**
     * Show edit form
     */
    public function edit(Category $category)
    {
        return view('super-admin.categories.edit', compact('category'));
    }

    /**
     * Update category
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|max:255|unique:categories,category_name,' . $category->id,
        ]);

        $oldName = $category->category_name;

        $category->update([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        Activity::log(
            'Category',
            'Update',
            "Updated category {$oldName} to {$category->category_name}."
        );

        return redirect()
            ->route('super-admin.categories.index')
            ->with('success', 'Category updated successfully');
    }

    /**
     * Delete category
     */
    public function destroy(Category $category)
    {
        $categoryName = $category->category_name;

        $category->delete();

        Activity::log(
            'Category',
            'Delete',
            "Deleted category {$categoryName}."
        );

        return redirect()
            ->route('super-admin.categories.index')
            ->with('success', 'Category deleted successfully');
    }
}
