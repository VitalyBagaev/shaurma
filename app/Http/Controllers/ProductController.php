<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function productsAdmin()
    {
        if (Auth::user()) {
            if (Auth::user()->role == 'admin') {
                $products = Product::with('categorie')->orderBy('created_at', 'desc')->get();
                $categories = Category::orderBy('name')->get();

                return view('productsAdmin', compact('products', 'categories'));
            }
        }

        return abort(404);
    }

    public function productCard(Product $product)
    {
        return view('product', compact('product'));
    }

    public function addProduct()
    {
        if (Auth::user()) {
            if (Auth::user()->role == 'admin') {
                $category = Category::all();
                $product = new Product;

                return view('addProduct', compact('category', 'product'));
            }
        }

        return abort(404);
    }

    public function storeProduct(StoreProductRequest $request)
    {
        $product = new Product;
        $product->name = $request->name;
        $product->categorie_id = $request->categorie_id;
        $product->counts = $request->counts;
        $product->price = $request->price;
        $product->photo = 'storage/photos/'.Storage::disk('photos')->putFile($request->file('photo'));
        $product->save();

        return redirect()->route('productsAdmin');
    }

    public function editProduct(Product $product)
    {
        if (Auth::user()) {
            if (Auth::user()->role == 'admin') {
                $category = Category::all();

                return view('addProduct', compact('category', 'product'));
            }
        }

        return abort(404);

    }

    public function updateProduct(EditProductRequest $request, Product $product)
    {
        $product->name = $request->name;
        $product->categorie_id = $request->categorie_id;
        $product->counts = $request->counts;
        $product->price = $request->price;
        if ($request->file('photo')) {
            $product->photo = 'storage/photos/'.Storage::disk('photos')->putFile($request->file('photo'));
        }
        $product->save();

        return redirect()->route('productsAdmin');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();

        return back();
    }
}
