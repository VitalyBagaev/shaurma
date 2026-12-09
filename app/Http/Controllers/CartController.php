<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addProductToCart(Product $product, Request $request)
    {
        $addToCart = Cart::where('user_id', Auth::id())->where('product_id', $product->id)->first();
        if ($addToCart) {
            $new = 1;
            if ($request->orderOperation) {
                $new = $request->orderOperation == 'plus' ? $addToCart->counts + 1 : $addToCart->counts - 1;
            }
            if ($new) {
                $addToCart->update(['counts' => $new]);
            } else {
                $addToCart->delete();
            }
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'counts' => 1,
            ]);
        }

        return redirect()->back();
    }

    public function deleteProductFromCart(Cart $cart)
    {
        $cart->delete();

        return redirect()->back();
    }
}
