<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserAuthRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function registerPage()
    {
        return view('register');
    }

    public function register(UserRegisterRequest $request)
    {
        $user = new User;
        $user->login = $request->login;
        $user->email = $request->email;
        $user->fullname = $request->fullname;
        $user->phone = $request->phone;
        $user->password = $request->password;
        $user->save();
        Auth::login($user);

        return redirect()->route('user');
    }

    public function authPage()
    {
        return view('login');
    }

    public function auth(UserAuthRequest $request)
    {
        $user = User::where('login', $request->login)->first();
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                Auth::login($user);
                if (Auth::user()->role == ('admin')) {
                    return redirect()->route('admin');
                }

                return redirect()->route('user');
            }
        }

        return back()->withErrors(['login' => 'Пользователь не найден'])->withInput();
    }

    public function catalog(Request $request)
    {
        $sort = ['created_at', 'desc'];
        if ($request->input('btnradio')) {
            $sort = explode(';', $request->input('btnradio'));
        }
        $products = Product::orderBy($sort[0], $sort[1])->where('counts', '>', '0')->get();
        $categories = Category::all();

        return view('index', compact('products', 'categories'));
    }

    public function filtration(Category $category, Request $request)
    {
        $sort = ['created_at', 'desc'];
        if ($request->input('btnradio')) {
            $sort = explode(';', $request->input('btnradio'));
        }
        $products = Product::where('categorie_id', $category->id)->where('counts', '>', '0')->orderBy($sort[0], $sort[1])->get();
        $categories = Category::all();

        return view('index', compact('products', 'categories'));
    }

    public function user()
    {
        if (Auth::user()) {
            $carts = Cart::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
            $orders = Order::with('orderdetails.product')->where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();

            return view('user', compact('carts', 'orders'));
        }

        return abort(404);

    }

    public function logout()
    {
        Auth::logout();

        return view('login');
    }
}
