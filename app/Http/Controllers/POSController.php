<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;

class POSController extends Controller
{
    /**
     * Show POS screen
     */
    public function index()
    {
        return view('pos.index', [
            'products' => Product::all(),
            'cart' => Session::get('pos_cart', [])
        ]);
    }

    /**
     * Add product to cart
     */
    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = Session::get('pos_cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $request->qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'cost' => $product->cost,
                'qty' => $request->qty
            ];
        }

        Session::put('pos_cart', $cart);

        return redirect('/')->with('success', 'Product added to cart');
    }

    /**
     * Remove item from cart
     */
    public function removeItem($id)
    {
        $cart = Session::get('pos_cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('pos_cart', $cart);
        }

        return redirect('/')->with('success', 'Item removed');
    }

    /**
     * Checkout and save sale + sale items
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'paid' => 'required|numeric|min:0'
        ]);

        $cart = Session::get('pos_cart', []);

        if (empty($cart)) {
            return redirect('/')->with('error', 'Cart is empty');
        }

        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        if ($request->paid < $total) {
            return redirect('/')->with('error', 'Paid amount is not enough');
        }

        // Create sale (no login system yet, user_id nullable)
        $sale = Sale::create([
            'date_time' => now(),
            'user_id' => session('pos_user_id'),
            'total' => $total,
            'paid' => $request->paid
        ]);

        // Save sale items + reduce stock
        foreach ($cart as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['id'],
                'qty' => $item['qty'],
                'cost' => $item['cost'],
                'price' => $item['price']
            ]);

            $product = Product::find($item['id']);
            $product->stock -= $item['qty'];
            $product->save();
        }

        // Clear cart
        Session::forget('pos_cart');

        return redirect('/')->with('success', 'Sale completed successfully');
    }
}
