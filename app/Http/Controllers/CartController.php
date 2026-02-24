<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;
use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        $appliedCoupon = session()->get('applied_coupon');
        $discount = 0;
        $discountPercentage = 0;

        if ($appliedCoupon) {
            $discount = $this->calculateDiscount($total, $appliedCoupon);
        }

        return view('cart.index', compact('cart', 'total', 'appliedCoupon', 'discount'));
    }

    private function calculateDiscount($cartTotal, $coupon)
    {
        if ($coupon['type'] == 'fixed') {
            return $coupon['value'];
        } else {
            return ($cartTotal * $coupon['value']) / 100;
        }
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string'
        ]);

        $code = strtoupper(trim($request->coupon_code));
        
        // Get cart total
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['quantity']);
        }

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }

        // Find coupon
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return redirect()->route('cart.index')->with('error', 'Invalid coupon code!');
        }

        if (!$coupon->status) {
            return redirect()->route('cart.index')->with('error', 'This coupon is inactive!');
        }

        // Check expiry
        if (Carbon::parse($coupon->expiry_date)->isPast()) {
            return redirect()->route('cart.index')->with('error', 'This coupon has expired!');
        }

        // Check minimum amount
        if ($coupon->min_amount && $total < $coupon->min_amount) {
            return redirect()->route('cart.index')->with('error', 'Minimum purchase amount is ₹' . $coupon->min_amount);
        }

        // Apply coupon
        session(['applied_coupon' => [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'min_amount' => $coupon->min_amount
        ]]);

        return redirect()->route('cart.index')->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return redirect()->route('cart.index')->with('success', 'Coupon removed!');
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image ?? null,
                'quantity' => $qty
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product added to cart');
    }

    public function update(Request $request)
    {
        $quantities = $request->get('quantities', []);
        $cart = session()->get('cart', []);

        foreach ($quantities as $id => $qty) {
            if (isset($cart[$id])) {
                if ((int)$qty <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['quantity'] = (int)$qty;
                }
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Cart updated');
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required']);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed');
    }
}
