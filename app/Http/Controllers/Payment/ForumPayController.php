<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Redirect;

class ForumPayController extends Controller
{
    public function pay(Request $request)
    {
        $order = Order::findOrFail($request->session()->get('order_id'));

        // Store initial unpaid status
        $order->payment_type = 'forumpay';
        $order->payment_status = 'unpaid';
        $order->save();

        // Redirect customer to ForumPay checkout page
        // (replace with actual ForumPay API call to create payment)
        $forumpayUrl = "https://forumpay.com/pay?order_id=" . $order->id;

        return Redirect::to($forumpayUrl);
    }

    // Webhook handler to update order after payment confirmation
    public function webhook(Request $request)
    {
        $orderId = $request->input('order_id');
        $status  = $request->input('status'); // success, failed, pending etc.

        $order = Order::find($orderId);

        if ($order) {
            if ($status == 'success') {
                $order->payment_status = 'paid';
            } else {
                $order->payment_status = 'failed';
            }
            $order->save();
        }

        return response()->json(['success' => true]);
    }
}
