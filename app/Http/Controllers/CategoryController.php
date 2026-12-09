<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function addCategory()
    {
        if (Auth::user()) {
            if (Auth::user()->role == 'admin') {
                $category = new Category;

                return view('addCategory', compact('category'));
            }
        }

        return abort(404);

    }

    public function categoryStore(StoreCategoryRequest $request)
    {
        $category = new Category;
        $category->name = $request->name;
        $category->save();

        return redirect()->route('productsAdmin');
    }

    public function editCategory(Category $category)
    {
        if (Auth::user()) {
            if (Auth::user()->role == 'admin') {
                return view('addCategory', compact('category'));
            }
        }

        return abort(404);
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category)
    {
        $category->name = $request->name;
        $category->save();

        return redirect()->route('productsAdmin');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();

        return back();
    }
}
