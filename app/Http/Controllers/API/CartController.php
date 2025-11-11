<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Thêm sản phẩm vào giỏ hàng
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        $product = Product::find($productId);

        $cart = session()->get('cart', []);

        if(isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'status' => 'success',
            'message' => "Đã thêm {$quantity} x {$product->name} vào giỏ hàng.",
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ], 200);
    }

    // Lấy trạng thái giỏ hàng
    public function status()
    {
        $cart = session()->get('cart', []);
        $totalItems = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'status' => 'success',
            'total_items' => $totalItems,
            'cart_items' => $cart
        ], 200);
    }

    // Xóa sản phẩm
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->input('product_id');

        if(isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
        }

        return response()->json([
            'status' => 'success',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ], 200);
    }

    // Cập nhật số lượng
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');

        if(isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }

        return response()->json([
            'status' => 'success',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ], 200);
    }
}
