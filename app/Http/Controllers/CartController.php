<?php

namespace App\Http\Controllers;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
        // GET USER CART
    public function index(Request $request)
    {
        $cart = Cart::with('food')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($cart);
    }

    // ADD TO CART
    public function store(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
        ]);

        $cartItem = Cart::where('user_id', $request->user()->id)
            ->where('food_id', $request->food_id)
            ->first();

        if ($cartItem) {

            $cartItem->increment('quantity');

        } else {

            Cart::create([
                'user_id' => $request->user()->id,
                'food_id' => $request->food_id,
                'quantity' => 1,
            ]);
        }

        return response()->json([
            'message' => 'Item added to cart'
        ]);
    }

    // UPDATE QUANTITY
   public function update(Request $request, $food_id)
    {
        $user = auth()->user();
    
        $cartItem = Cart::where('user_id', $user->id)
            ->where('food_id', $food_id)
            ->first();
    
        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found'
            ], 404);
        }
    
        if ($request->type === "inc") {
    
            $cartItem->quantity += 1;
    
        } else {
    
            $cartItem->quantity -= 1;
    
            if ($cartItem->quantity <= 0) {
                $cartItem->delete();
    
                return response()->json([
                    'message' => 'Item removed'
                ]);
            }
        }
        $cartItem->save();
    
        return response()->json([
            'message' => 'Cart updated',
            'cart' => $cartItem
        ]);
    }

    public function destroy(Request $request, $food_id)
    {
        $cart = Cart::where('user_id', $request->user()->id)
            ->where('food_id', $food_id)
            ->first();
    
        if (!$cart) {
            return response()->json([
                'message' => 'Item not found'
            ], 404);
        }
    
        $cart->delete();
    
        return response()->json([
            'message' => 'Item removed'
        ]);
    }
}
