<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'customers' => User::where('role', 'pelanggan')->count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'revenue' => Order::sum('total'),
            'open_complaints' => Complaint::where('status', '!=', 'resolved')->count(),
        ];

        $categories = Category::all();
        $products = Product::with(['category', 'sizes'])->latest()->get();
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        $complaints = Complaint::with(['user', 'order'])->latest()->get();
        $promos = Promo::latest()->get();

        return view('admin.dashboard', compact('stats', 'categories', 'products', 'orders', 'complaints', 'promos'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:1000',
            'description' => 'nullable|string',
            'size' => 'required|string|max:30',
            'stock' => 'required|integer|min:0',
        ]);

        $slug = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $product = Product::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'is_active' => true,
        ]);

        ProductSize::create([
            'product_id' => $product->id,
            'size' => $data['size'],
            'stock' => $data['stock'],
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $data['status']]);
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function replyComplaint(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'response' => 'required|string|min:3',
            'status' => 'required|in:open,process,resolved',
        ]);

        $complaint->update([
            'response' => $data['response'],
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Tanggapan pengaduan tersimpan.');
    }

    public function storePromo(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:40|unique:promos,code',
            'title' => 'required|string|max:150',
            'discount' => 'required|integer|min:1000',
            'valid_until' => 'required|date',
            'target_level' => 'nullable|string|max:30',
        ]);

        Promo::create([
            'code' => strtoupper($data['code']),
            'title' => $data['title'],
            'discount' => $data['discount'],
            'valid_until' => $data['valid_until'],
            'target_level' => $data['target_level'] ?? 'Bronze',
        ]);

        return back()->with('success', 'Promo baru ditambahkan.');
    }
}
