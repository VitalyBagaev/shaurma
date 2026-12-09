<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function admin(Request $request)
    {
        if (Auth::user()->role == 'admin') {
            $sort = ['created_at', 'desc'];
            if ($request->input('btnradio')) {
                $sort = explode(';', $request->input('btnradio'));
            }

            $orders = Order::with('orderdetails', 'user', 'cancellReason');

            if ($sort[0] == 'status') {
                $orders = $orders->where('status', $sort[1]);
            }

            $orders = $orders->orderBy('created_at', 'desc')->get();

            return view('admin', compact('orders'));
        }

        return abort(404);
    }
}
