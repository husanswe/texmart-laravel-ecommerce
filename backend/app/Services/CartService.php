<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getOrCreateCart(Request $request) 
    {
        $user = Auth::guard('sanctum')->user();

        if ($user) {
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
                'session_id' => null
            ]);

            return $cart;
        }


        $cartToken = $request->header('X-Cart-Token');

        if($cartToken) {
            $cart = Cart::where('session_id', $cartToken)->first();

            if($cart) {
                return $cart;
            }
        }

        $cartToken = $cartToken ?: (string) Str::uuid();

        return Cart::create([
            'user_id' => null,
            'session_id' => $cartToken
        ]);
    }

    public function addItem(Request $request, int $variantId, int $quantity)
    {
        $cart = $this->getOrCreateCart($request);
        
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_variant_id', $variantId)
            ->first();

        $variant = ProductVariant::findOrFail($variantId);

        $totalQuantity = ($cartItem?->quantity ?? 0) + $quantity;

        if ($totalQuantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => __('Tovar soni stokdagidan oshib ketdi!')
            ]);
        }

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_variant_id' => $variantId,
                'quantity' => $quantity
            ]);
        }

        return $cart->load('cartItems');
    }

    public function updateItem(Request $request, int $itemId, int $quantity)
    {
        $cart = $this->getOrCreateCart($request);

        $cartItem = $cart->cartItems()
            ->where('id', $itemId)
            ->firstOrFail();

        
        $variant = ProductVariant::findOrFail($cartItem->product_variant_id);
        
        // Reject only increases past stock — reducing an over-stock quantity must always work.
        if ($quantity > $cartItem->quantity && $quantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => __("So'ralgan miqdor mavjud zaxiradan oshib ketdi.")
            ]);
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $cart->load('cartItems');
    }


    public function removeItem(Request $request, int $itemId)
    {   
        $cart = $this->getOrCreateCart($request);

        $cartItem = $cart->cartItems()
            ->where('id', $itemId)
            ->firstOrFail();

        $cartItem->delete();

        return $cart->load('cartItems');
    }   

    public function mergeGuestCart(User $user, string $cartToken)
    {
        return DB::transaction(function() use($user, $cartToken) {

            $guestCart = Cart::where('session_id', $cartToken)
                ->whereNull('user_id')
                ->with('cartItems')
                ->first();

            if (!$guestCart) {
                return null;
            }

        
            $userCart = Cart::firstOrCreate(
                ['user_id' => $user->id], 
                ['session_id' => null]
            );


            foreach ($guestCart->cartItems as $guestItem) {
                $existingItem = $userCart->cartItems()
                    ->where('product_variant_id', $guestItem->product_variant_id)
                    ->first();

                $variant = ProductVariant::findOrFail(
                    $guestItem->product_variant_id
                );

                $totalQuantity = ($existingItem?->quantity ?? 0)
                    + $guestItem->quantity;
                
                if ($totalQuantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'quantity' => __('Mahsulot miqdori mavjud zaxiradan oshib ketdi.')
                    ]);
                }

                if ($existingItem) {
                    $existingItem->increment('quantity', $guestItem->quantity);
                } else {
                    $guestItem->update([
                        'cart_id' => $userCart->id
                    ]);
                }
            }
            
            $guestCart->delete();

            return $userCart->load('cartItems');
        });
    }
}