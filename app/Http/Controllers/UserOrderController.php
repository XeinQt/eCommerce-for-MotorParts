<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with('orderItems.product')->latest()->get();
        
        return view('user.orders', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'zip_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,ewallet,card',
            'payment_provider' => 'nullable|string|max:50|required_if:payment_method,ewallet',
            'payment_reference' => 'nullable|string|max:100|required_if:payment_method,ewallet',
            'card_number' => 'nullable|string|max:25|required_if:payment_method,card',
            'card_expiry' => 'nullable|string|max:7|required_if:payment_method,card', // MM/YY or MM/YYYY
            'card_cvv' => 'nullable|string|max:4|required_if:payment_method,card',
        ]);

        $carts = Auth::user()->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();
        try {
            // Create full address string
            $fullAddress = $request->street_address . ', ' . $request->city . ', ' . $request->province . ' ' . $request->zip_code;

            $paymentMethod = $request->payment_method;
            $paymentProvider = null;
            $paymentReference = null;
            $cardLast4 = null;

            if ($paymentMethod === 'ewallet') {
                $paymentProvider = $request->payment_provider;
                $paymentReference = $request->payment_reference;
            } elseif ($paymentMethod === 'card') {
                // Never store full card number / CVV. Only keep last4 for reference.
                $digits = preg_replace('/\D+/', '', (string) $request->card_number);
                $cardLast4 = $digits ? substr($digits, -4) : null;
            }

            // Calculate totals
            $subtotal = $carts->sum(function ($cart) {
                return $cart->product->price * $cart->quantity;
            });
            $deliveryFee = 50.00;
            $totalAmount = $subtotal + $deliveryFee;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $fullAddress,
                'street_address' => $request->street_address,
                'city' => $request->city,
                'province' => $request->province,
                'zip_code' => $request->zip_code,
                'phone' => $request->phone,
                'notes' => $request->notes,
                'payment_method' => $paymentMethod,
                'payment_provider' => $paymentProvider,
                'payment_reference' => $paymentReference,
                'card_last4' => $cardLast4,
            ]);

            // Create order items
            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->price,
                    'subtotal' => $cart->product->price * $cart->quantity,
                ]);

                // Update product quantity
                $cart->product->decrement('quantity', $cart->quantity);
            }

            // Clear cart
            Auth::user()->carts()->delete();

            DB::commit();

            return redirect()->route('user.orders')->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to place order: ' . $e->getMessage())->withInput();
        }
    }
}
