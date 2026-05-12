<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;

class PaymentController extends Controller
{
    public function createOrder(Request $request)
{
    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    $amount = $request->amount * 100;

    $razorpayOrder = $api->order->create([
        'receipt' => 'rcpt_' . rand(1000, 9999),
        'amount' => $amount,
        'currency' => 'INR'
    ]);

    if (!$request->order_id) {
        return response()->json([
            'message' => 'order_id missing'
        ], 400);
    }

    Payment::create([
        'order_id' => $request->order_id,
        'order_payment_id' => $razorpayOrder['id'],
        'amount' => $request->amount,
        'status' => 'pending'
    ]);

    return response()->json([
        'key' => env('RAZORPAY_KEY'),
        'order_id' => $razorpayOrder['id'],
        'amount' => $amount
    ]);
}

   public function verifyPayment(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    
        try {
    
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];
    
            $api->utility->verifyPaymentSignature($attributes);
    
            // FIND PAYMENT
            $payment = Payment::where(
                'order_payment_id',
                $request->razorpay_order_id
            )->first();
    
            // UPDATE PAYMENT
            $payment->update([
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'success'
            ]);
    
            // FIND ORDER
            $order = Order::find($payment->order_id);
    
            // UPDATE ORDER STATUS
            $order->update([
                'status' => 'Pending'
            ]);
    
            // GET USER CART
            $cartItems = Cart::where('user_id', $order->user_id)->get();
    
            // CREATE ORDER ITEMS
            foreach ($cartItems as $item) {
    
                OrderItem::create([
                    'order_id' => $order->id,
                    'food_id' => $item->food_id,
                    'quantity' => $item->quantity,
                    'price' => $item->food->price
                ]);
            }
    
            // CLEAR CART
            Cart::where('user_id', $order->user_id)->delete();
    
            return response()->json([
                'message' => 'Payment successful'
            ]);
    
        } catch (\Exception $e) {
    
            return response()->json([
                'message' => 'Payment failed',
                'error' => $e->getMessage()
            ], 400);
        }
     }
}

