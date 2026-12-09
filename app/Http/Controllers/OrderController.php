<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusRequest;
use App\Http\Requests\StoreCancellReason;
use App\Http\Requests\StoreOrderRequest;
use App\Models\CancellReason;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function placeAnOrder(StoreOrderRequest $request)
    {
        $carts = Cart::where('user_id', Auth::id())->get();
        $error = null;
        foreach ($carts as $cart) {
            $product = Product::find($cart->product_id);
            if ($product->counts < $cart->counts) {
                $error .= 'Не хватает - '.$product->name.'. В наличии: '.$product->counts.'. ';
            }
        }
        if ($error) {
            return redirect()->route('user')->withErrors(['error' => $error]);
        }
        $order = new Order;
        $order->user_id = Auth::id();
        $order->address = $request->address;
        $order->phone = $request->phone;
        $order->payment = $request->payment;
        $order->date = $request->date;
        $order->save();

        foreach ($carts as $cart) {
            $orderdetails = new OrderDetail;
            $orderdetails->order_id = $order->id;
            $orderdetails->product_id = $cart->product_id;
            $orderdetails->counts = $cart->counts;
            $orderdetails->price = $cart->product->price;
            $orderdetails->save();

            $product = Product::find($cart->product_id);
            $product->update(['counts' => $product->counts - $cart->counts]);

            $cart->delete();
        }

        return redirect()->route('user');
    }

    public function deleteOrder(Order $order)
    {
        if ($order->user_id !== Auth::id() || $order->status !== 'new') {
            return abort(403);
        }

        $order->delete();

        return redirect()->back();
    }

    public function statusUpdate(StatusRequest $request, Order $order)
    {
        $order->status = $request->status;
        if ($order->status == 'cancelled') {
            $order->save();

            return view('statusChange', compact('order'));
        }

        CancellReason::where('order_id', $order->id)->delete();
        $order->save();

        return redirect()->back();
    }

    public function cancellReason(StoreCancellReason $request, Order $order)
    {
        CancellReason::updateOrCreate(
            ['order_id' => $order->id],
            ['reason' => $request->reason]
        );

        return redirect()->route('admin');
    }
}
