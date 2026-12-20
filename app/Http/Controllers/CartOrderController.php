<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartOrderController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'size_id' => 'required|exists:product_sizes,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $size = ProductSize::where('id', $data['size_id'])
            ->where('product_id', $product->id)
            ->firstOrFail();

        $cart = session()->get('cart', []);
        $key = $product->id . '-' . $size->id;
        $qtyBaru = ($cart[$key]['qty'] ?? 0) + $data['qty'];

        if ($qtyBaru > $size->stock) {
            return back()->withErrors(['qty' => 'Jumlah melebihi stok tersedia.']);
        }

        $cart[$key] = [
            'product_id' => $product->id,
            'size_id' => $size->id,
            'name' => $product->name,
            'size' => $size->size,
            'price' => $product->price,
            'qty' => $qtyBaru,
        ];

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function remove($key)
    {
        $cart = session()->get('cart', []);
        unset($cart[$key]);
        session()->put('cart', $cart);
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:5',
            'note' => 'nullable|string|max:255',
            'use_voucher' => 'nullable|boolean',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        try {
            DB::transaction(function () use ($request, $cart) {
                $total = 0;
                foreach ($cart as $item) {
                    $sizeRow = ProductSize::where('id', $item['size_id'])->lockForUpdate()->firstOrFail();
                    if ($sizeRow->stock < $item['qty']) {
                        throw new \RuntimeException("Stok {$item['name']} ({$sizeRow->size}) tidak mencukupi.");
                    }
                    $total += $item['price'] * $item['qty'];
                }

                $user = auth()->user();
                $discount = 0;
                $redeemedPoints = 0;

                if ($request->boolean('use_voucher') && $user->points >= 50) {
                    $redeemedPoints = 50;
                    $discount = min(10000, $total);
                }

                $finalTotal = max(0, $total - $discount);

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'RS-' . now()->format('YmdHis'),
                    'total' => $finalTotal,
                    'discount' => $discount,
                    'status' => 'pending',
                    'shipping_address' => $request->shipping_address,
                    'note' => $request->note,
                ]);

                foreach ($cart as $item) {
                    $sizeRow = ProductSize::where('id', $item['size_id'])->lockForUpdate()->first();
                    $sizeRow->decrement('stock', $item['qty']);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'size' => $sizeRow->size,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'subtotal' => $item['price'] * $item['qty'],
                    ]);
                }

                if ($redeemedPoints > 0) {
                    $user->decrement('points', $redeemedPoints);
                    PointTransaction::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'type' => 'redeem',
                        'points' => -$redeemedPoints,
                        'description' => 'Tukar voucher Rp10.000 pada ' . $order->order_number,
                    ]);
                }

                $earnedPoints = intdiv($finalTotal, 10000);
                if ($earnedPoints > 0) {
                    $user->refresh();
                    $newPoints = $user->points + $earnedPoints;
                    $level = $newPoints >= 300 ? 'Gold' : ($newPoints >= 100 ? 'Silver' : 'Bronze');
                    $user->update(['points' => $newPoints, 'level_member' => $level]);

                    PointTransaction::create([
                        'user_id' => $user->id,
                        'order_id' => $order->id,
                        'type' => 'earn',
                        'points' => $earnedPoints,
                        'description' => 'Poin pesanan ' . $order->order_number,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        session()->forget('cart');
        return redirect()->route('profile.index')->with('success', 'Pesanan berhasil dibuat.');
    }
}
