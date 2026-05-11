<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;

class OrderController extends Controller
{
   public function store(Request $request)
{
    $user = auth()->user();

    $order = Order::create([
        'user_id' => $user->id,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'address' => $request->street,
        'city' => $request->city,
        'state' => $request->state,
        'zip' => $request->zip,
        'phone' => $request->phone,
        'total_price' => $request->total_price,
        'status' => 'pending',
    ]);

    return response()->json([
        'message' => 'Order created',
        'order' => $order
    ]);
}

    public function index()
    {
        $user = auth()->user();

        $orders = Order::with('items.food')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }
}
