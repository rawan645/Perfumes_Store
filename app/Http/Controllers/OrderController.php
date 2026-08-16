<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function buyNow(Request $request, Product $product)
    {
        $user = Auth::user();

        // You could customize quantity, for now we'll default to 1
        $quantity = 1;

        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'order_price' => $product->price * $quantity,
        ]);



        return redirect()->route('orders')->with('success', 'Order placed successfully!');
    }

    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            \Log::error('User not authenticated when accessing orders');
            abort(403, 'User not authenticated');
        }

        \Log::info('Loading orders for user: ' . $user->id);
        $orders = Order::where('user_id', $user->id)->with('product')->get();
        \Log::info('Found ' . $orders->count() . ' orders for user: ' . $user->id);

        return view('orders', compact('orders'));
    }
}
