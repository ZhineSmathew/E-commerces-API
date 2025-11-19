<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
         $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string',
            'qty' => 'required|integer|min:1'
        ]);
        //find the product
        $product = Product::with('sizes')->findOrFail($request->product_id);

            if ($product->sizes->count() > 0) {
            
            //product uses size-wise pricing and size must be valid
            $sizePrice = $product->sizes->where('size', $request->size)->first();

            if (!$sizePrice) {
                return response()->json([
                    'error' => 'Invalid size selected for this product'
                ], 422);
            }

            $price = $sizePrice->price;
            
        } else {
            // Product has its own price
            $price = $product->price;
        }
            //save the cart item
            $cart = Cart::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'size' => $request->size,
                'qty' => $request->qty,
                'price' => $price,
                'total' => $price * $request->qty,
            ]);

            return response()->json([
            'message' => 'Added to cart successfully',
            'cart' => $cart
        ]);
    }

    public function update(Request $req, $id)
    {
        $req->validate(['qty'=>'required|integer|min:1']);
        // Check the cart item belongs to the user
        $cart = Cart::where('id',$id)->where('user_id',$req->user()->id)->firstOrFail();
        $cart->qty = $req->qty;
        $cart->save();
        return response()->json(['message' => 'Cart updated successfully', 'cart' => $cart]);
    }

    public function destroy(Request $req, $id)
    {
        // Check the cart item belongs to the user
        $cart = Cart::where('id',$id)->where('user_id',$req->user()->id)->firstOrFail();
        $cart->delete();
        return response()->json(['message'=>'deleted']);
    }

}
