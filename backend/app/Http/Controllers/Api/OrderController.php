<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;
use App\Jobs\SendOrderConfirmationEmail;


class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $orders
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone' => 'required|string|max:20'
        ]);

        $user = $request->user();


        $order = DB::transaction(function() use($user, $validated) {

            $cart = Cart::where('user_id', $user->id)
            ->with('cartItems')
            ->first();

            if (!$cart || !$cart->cartItems()->exists()) {
                throw ValidationException::withMessages([
                    'cart' => __('Savat bo\'sh yoki mavjud emas.')
                ]);
            }

            $cart->load('cartItems');


            $totalAmount = 0;

            foreach ($cart->cartItems as $cartItem) {
                $variant = ProductVariant::where('id', $cartItem->product_variant_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($cartItem->quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'cart' => __('Mahsulot zaxirasi yetarli emas.')
                    ]);
                }

                $lineTotal = $variant->price * $cartItem->quantity;
                $totalAmount += $lineTotal;
            }


            $date = now()->format('Ymd');
            $random = Str::upper(Str::random());
            
            do {
                $date = now()->format('Ymd');
                $random = Str::upper(Str::random(8));

                $orderNumber = 'ORD-' . $date . '-' . $random;
            } while (Order::where('order_number', $orderNumber)->exists());


            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone']
            ]);

            foreach ($cart->cartItems as $cartItem) {
                $variant = ProductVariant::findOrFail($cartItem->product_variant_id);
                
                OrderItem::create([
                    'order_id' => $order->id, 
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,  
                    'sku' => $variant->sku, 
                    'price_at_purchase' => $variant->price, 
                    'quantity' => $cartItem->quantity
                ]);
                
                $variant->decrement('stock', $cartItem->quantity);
            }


            $cart->cartItems()->delete();

            return $order;
        });

        SendOrderConfirmationEmail::dispatch($order);
        
        return response()->json([
            'message' => __('Order created successfully.'),
            'data' => $order
        ], 201);
    }


    public function show(Request $request, string $id)
    {
        $user = $request->user();

        $order = Order::where('user_id', $user->id)
            ->where('id', $id)
            ->with('orderItems')
            ->firstOrFail();

        Gate::authorize('view', $order);

        return response()->json([
            'data' => $order
        ]);
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
}
