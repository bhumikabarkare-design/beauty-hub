<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{


public function placeOrder()
{
    $cart = session()->get('cart', []);

    if(empty($cart)) {
        return back()->with('error','Cart is empty!');
    }

    $total = 0;
    foreach($cart as $item){
        $total += $item['price'] * $item['quantity'];
    }

    // Calculate discount if coupon applied
    $appliedCoupon = session()->get('applied_coupon');
    $discount = 0;
    $coupon_code = null;

    if($appliedCoupon) {
        if($appliedCoupon['type'] == 'fixed') {
            $discount = $appliedCoupon['value'];
        } else {
            $discount = ($total * $appliedCoupon['value']) / 100;
        }
        $coupon_code = $appliedCoupon['code'];
    }

    // Final amount after discount
    $finalAmount = $total - $discount;

    $order = Order::create([
        'user_id' => auth()->id(),
        'total_amount' => $finalAmount,
        'discount_amount' => $discount,
        'coupon_code' => $coupon_code,
        'order_status' => 'pending'
    ]);

    foreach($cart as $item){
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'quantity' => $item['quantity'],
            'price' => $item['price'],
        ]);
    }

    session()->forget('cart');
    session()->forget('applied_coupon');

    return redirect()->route('home')
        ->with('success','Order placed successfully!');
}


public function myOrders()
{
    $orders = Order::with('items.product')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('user.orders.index', compact('orders'));
}

public function cancelOrder($id)
{
    $order = \App\Models\Order::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    if($order->order_status !== 'pending'){
        return back()->with('error', 'Order cannot be cancelled.');
    }

    $order->update([
        'order_status' => 'cancelled'
    ]);

    return back()->with('success', 'Order cancelled successfully.');
}


}
