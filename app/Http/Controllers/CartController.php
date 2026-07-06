<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        return view('cart.index', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // [FIX #16] Validasi variant milik product yang benar
        if ($request->product_variant_id) {
            $variantBelongsToProduct = $product->variants()->where('id', $request->product_variant_id)->exists();
            if (!$variantBelongsToProduct) {
                if ($request->ajax()) return response()->json(['error' => 'Varian tidak valid untuk produk ini.'], 400);
                return back()->with('error', 'Varian tidak valid untuk produk ini.');
            }
        }
        
        if ($product->stock < $request->qty) {
            if ($request->ajax()) return response()->json(['error' => 'Stok tidak mencukupi.'], 400);
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->where('product_variant_id', $request->product_variant_id)
                            ->first();

        if ($cartItem) {
            $newQty = $cartItem->qty + $request->qty;
            if ($product->stock < $newQty) {
                if ($request->ajax()) return response()->json(['error' => 'Total di keranjang melebihi stok tersedia.'], 400);
                return back()->with('error', 'Total di keranjang melebihi stok tersedia.');
            }
            $cartItem->update(['qty' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'product_variant_id' => $request->product_variant_id,
                'qty' => $request->qty,
            ]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => 'Produk ditambahkan ke keranjang.',
                'cart_count' => CartItem::where('user_id', Auth::id())->sum('qty')
            ]);
        }

        if ($request->has('action') && $request->action === 'buy_now') {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cart)
    {
        if ($cart->user_id !== Auth::id()) abort(403);

        $request->validate(['qty' => 'required|integer|min:1']);
        
        if ($cart->product->stock < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart->update(['qty' => $request->qty]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(CartItem $cart)
    {
        if ($cart->user_id !== Auth::id()) abort(403);
        $cart->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
